<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $totalCars       = Car::count();
        $totalOrders     = Order::count();
        $totalRevenue    = Order::where('Status', 'paid')
                            ->get()
                            ->sum(fn($order) => (float) $order->Total_Amount);
        $totalClients    = Client::count();
        $completedOrders = Order::where('Status', 'paid')->count();

        // ── Line Chart : somme des ventes par mois ──
        $orders = Order::where('Status', 'paid')
            ->whereYear('created_at', Carbon::now()->year)
            ->get(['Total_Amount', 'created_at']);

        $salesLabels = [];
        $salesData   = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthOrders = $orders->filter(
                fn($o) => Carbon::parse($o->created_at)->month === $m
            );

            $sum = $monthOrders->reduce(function ($carry, $o) {
                $clean = trim(str_replace(',', '.', $o->Total_Amount));
                return $carry + (is_numeric($clean) ? (float) $clean : 0);
            }, 0);

            $salesLabels[] = Carbon::create()->month($m)->translatedFormat('F');
            $salesData[]   = round($sum, 2);
        }

        $salesLabelsJson = json_encode($salesLabels);
        $salesDataJson   = json_encode($salesData);

        

        // ── Pie Chart : nombre de orders par Status ──
        $ordersByStatus = Order::selectRaw('Status, COUNT(*) as total')
            ->groupBy('Status')
            ->get();

        $statusLabels = $ordersByStatus->pluck('Status')->toArray();
        $statusData   = $ordersByStatus->pluck('total')->toArray();

        $statusLabelsJson = json_encode($statusLabels);
        $statusDataJson   = json_encode($statusData);

        // ── Bar Chart : Top 4 voitures les plus commandées ──
        $topCars = Car::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(4)
            ->get(['id_car', 'Brand', 'Model']);

        // Limiter à 15 caractères
        $topCarsLabels = $topCars->map(fn($c) => 
            mb_strimwidth($c->Brand . ' ' . $c->Model, 0, 15, '...')
        )->toArray();
        $topCarsData   = $topCars->pluck('orders_count')->toArray();

        $topCarsLabelsJson = json_encode($topCarsLabels);
        $topCarsDataJson   = json_encode($topCarsData);

        // ── Column Chart : nombre de orders par mois ──
        $ordersPerMonth = Order::whereYear('created_at', Carbon::now()->year)
            ->get(['created_at'])
            ->groupBy(fn($o) => Carbon::parse($o->created_at)->month);

        $ordersMonthLabels = [];
        $ordersMonthData   = [];

        for ($m = 1; $m <= 12; $m++) {
            $ordersMonthLabels[] = Carbon::create()->month($m)->translatedFormat('M'); // Jan, Fév...
            $ordersMonthData[]   = isset($ordersPerMonth[$m]) 
                                    ? count($ordersPerMonth[$m]) 
                                    : 0;
        }

        $ordersMonthLabelsJson = json_encode($ordersMonthLabels);
        $ordersMonthDataJson   = json_encode($ordersMonthData);

        // ── Pending Orders avec détails ──
        $pendingOrdersList = Order::where('Status', 'Pending')
            ->with(['client', 'car'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'totalOrders',
            'totalRevenue',
            'totalClients',
            'completedOrders',
            'salesLabelsJson',
            'salesDataJson',
            'statusLabelsJson',
            'statusDataJson',
            'topCarsLabelsJson',
            'topCarsDataJson',
            'ordersMonthLabelsJson',
            'ordersMonthDataJson',
            // Pending orders
            'pendingOrdersList',
        ));
    }
}