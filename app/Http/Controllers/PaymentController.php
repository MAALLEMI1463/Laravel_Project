<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Car;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class PaymentController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // 1. CHECKOUT — Créer Order + Stripe Session
    // ─────────────────────────────────────────────────────────────
    public function checkout(Request $request, $car_id)
    {
        $client = Auth::guard('client')->user();
        $car    = Car::findOrFail($car_id);

        // ✅ Récupérer le prix réel de la voiture
        $price = ($car->price && $car->price > 0) ? (float)$car->price : 1.00;

        // Étape 1 : Créer l'order avec status "pending"
        $order = Order::create([
            'Client_id'         => $client->id_Client,
            'Car_id'            => $car->id_car,
            'Order_Date'        => now()->toDateString(),
            'Status'            => 'Pending',
            'Total_Amount'      => $price,        // ✅ prix réel de la voiture
            'Stripe_session_id' => null,
        ]);

        // Étape 2 : Créer la Stripe Checkout Session
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],

            'payment_method_options' => [
                'card' => [
                    'request_three_d_secure' => 'automatic',
                ],
            ],

            'phone_number_collection' => [
                'enabled' => false,
            ],

            'line_items' => [[
                'price_data' => [
                    'currency'    => 'usd',
                    'unit_amount' => (int)round($price * 100), // ✅ centimes ex: 40.00$ → 4000
                    'product_data' => [
                        'name' => ($car->Brand && $car->Model)
                                    ? trim($car->Brand . ' ' . $car->Model)
                                    : 'Location de voiture',
                        'description' => ($car->Description && trim($car->Description) !== '')
                                    ? $car->Description
                                    : 'Réservation de véhicule',
                    ],
                ],
                'quantity' => 1,
            ]],

            'mode'        => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('payment.cancel'),
            'metadata'    => [
                'order_id' => $order->id_Order,
            ],
        ]);

        // Étape 3 : Sauvegarder stripe_session_id dans l'order
        $order->update([
            'Stripe_session_id' => $session->id,
        ]);

        // Étape 4 : Rediriger vers Stripe
        return redirect($session->url);
    }

    // ─────────────────────────────────────────────────────────────
    // 2. WEBHOOK — Mise à jour status via Stripe
    // ─────────────────────────────────────────────────────────────
    public function webhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        // Étape 1 : Vérifier la signature du webhook
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Webhook error: ' . $e->getMessage()], 400);
        }

        // Étape 2 : Gérer les événements
        switch ($event->type) {

            // ✅ Paiement réussi
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->updateOrderStatus($session->id, 'paid');
                break;

            // ❌ Paiement échoué (async)
            case 'checkout.session.async_payment_failed':
                $session = $event->data->object;
                $this->updateOrderStatus($session->id, 'failed');
                break;

            // ❌ Paiement échoué (intent)
            case 'payment_intent.payment_failed':
                $paymentIntent = $event->data->object;
                // Retrouver via payment_intent sur la session
                $this->updateOrderByPaymentIntent($paymentIntent->id);
                break;
        }

        return response()->json(['status' => 'ok'], 200);
    }

    // ─────────────────────────────────────────────────────────────
    // Helpers privés
    // ─────────────────────────────────────────────────────────────

    private function updateOrderStatus(string $stripeSessionId, string $status): void
    {
        $order = Order::where('Stripe_session_id', $stripeSessionId)->first();

        if ($order) {
            $order->update(['Status' => $status]);
        }
    }

    private function updateOrderByPaymentIntent(string $paymentIntentId): void
    {
        // Chercher la session Stripe liée à ce payment_intent
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessions = StripeSession::all([
            'payment_intent' => $paymentIntentId,
            'limit'          => 1,
        ]);

        if (!empty($sessions->data)) {
            $this->updateOrderStatus($sessions->data[0]->id, 'failed');
        }
    }
}