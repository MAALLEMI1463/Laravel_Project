<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Mail\SendOtpCode;
use App\Models\ClientEmailVerification;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
class ClientController extends Controller
{

        // ─── Auth ────────────────────────────────────────────

    public function showRegister()
    {
        return view('client.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'Email'     => 'required|email|unique:clients,Email',
            'Password'  => 'required|min:6|confirmed',
            'Telephone' => 'required|numeric',
            'Addresse'  => 'required|string',
        ]);

        // Créer le client avec email_verified_at = null
        $client = Client::create([
            'Email'             => $request->Email,
            'Password'          => $request->Password,
            'Telephone'         => $request->Telephone,
            'Addresse'          => $request->Addresse,
            'email_verified_at' => null,
        ]);
        // Générer et envoyer le code OTP
        $this->generateAndSendOtp($client);

        // Rediriger vers la page de vérification OTP
        return redirect()->route('client.otp.show', ['email' => $client->Email])
                        ->with('success', 'Compte créé ! Un code OTP a été envoyé à votre adresse e-mail.');
    }

    // ─────────────────────────────────────────────
    // SHOW OTP FORM
    // ─────────────────────────────────────────────
    public function showOtp(Request $request)
    {
        $email = $request->query('email');
 
        if (!$email) {
            return redirect()->route('client.register');
        }
 
        return view('client.otp', compact('email'));
    }
 
    // ─────────────────────────────────────────────
    // VERIFY OTP
    // ─────────────────────────────────────────────
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'Email' => 'required|email',
            'code'  => 'required|digits:6',
        ]);
 
        $client = Client::where('Email', $request->Email)->first();
 
        if (!$client) {
            return back()->withErrors(['code' => 'Client introuvable.'])->withInput();
        }
 
        if ($client->email_verified_at) {
            return redirect()->route('client.login')->with('success', 'E-mail déjà vérifié. Connectez-vous.');
        }
 
        // Chercher le code le plus récent
        $verification = ClientEmailVerification::where('client_id', $client->id_Client)
            ->where('code', $request->code)
            ->latest('created_at')
            ->first();
 
        if (!$verification) {
            return back()->withErrors(['code' => 'Code OTP invalide.'])->withInput();
        }
 
        if ($verification->isExpired()) {
            return back()->withErrors(['code' => 'Code OTP expiré. Veuillez en demander un nouveau.'])->withInput();
        }
 
        // Marquer l'email comme vérifié
        $client->update(['email_verified_at' => Carbon::now()]);
 
        // Supprimer tous les codes de ce client
        ClientEmailVerification::where('client_id', $client->id_Client)->delete();
 
        return redirect()->route('client.login')->with('success', 'E-mail vérifié avec succès ! Connectez-vous.');
    }
 
    // ─────────────────────────────────────────────
    // RESEND OTP
    // ─────────────────────────────────────────────
    public function resendOtp(Request $request)
    {
        $request->validate([
            'Email' => 'required|email',
        ]);
 
        $client = Client::where('Email', $request->Email)->first();
 
        if (!$client) {
            return back()->withErrors(['Email' => 'Client introuvable.'])->withInput();
        }
 
        if ($client->email_verified_at) {
            return redirect()->route('client.login')->with('success', 'E-mail déjà vérifié.');
        }
 
        // Supprimer les anciens codes
        ClientEmailVerification::where('client_id', $client->id_Client)->delete();
 
        // Générer et envoyer un nouveau code
        $this->generateAndSendOtp($client);
 
        return back()->with('success', 'Un nouveau code OTP a été envoyé à votre adresse e-mail.');
    }



    public function showLogin()
    {
        return view('client.login');
    }

    // ─── Login avec Auth guard client ─────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'Email'    => 'required|email',
            'Password' => 'required',
        ]);
 
        $client = Client::where('Email', $request->Email)->first();
 
        // Comparer le mot de passe sans hash
        if ($client && $client->Password === $request->Password) {
 
            // Bloquer si email non vérifié
            if (!$client->email_verified_at) {
                return redirect()->route('client.otp.show', ['email' => $client->Email])
                                 ->withErrors(['Email' => 'Veuillez vérifier votre adresse e-mail avant de vous connecter.']);
            }
 
            Auth::guard('client')->login($client);
            $request->session()->regenerate();
            return redirect()->route('client.home');
        }
 
        return back()->withErrors([
            'Email' => 'Email ou mot de passe incorrect.',
        ])->withInput();
    }

    // ─── Logout ───────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('client.login');
    }

    // ─────────────────────────────────────────────
    // HELPER : Générer et envoyer OTP
    // ─────────────────────────────────────────────
    private function generateAndSendOtp(Client $client): void
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
 
        ClientEmailVerification::create([
            'client_id'  => $client->id_Client,
            'code'       => $code,
            'expired_at' => Carbon::now()->addMinutes(10),
            'created_at' => Carbon::now(),
        ]);
 
        Mail::to($client->Email)->send(new SendOtpCode($code));
    }

}
