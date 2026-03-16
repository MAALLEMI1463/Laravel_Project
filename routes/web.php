<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;

// Redirection de la page d'accueil
// Route::get('/', function () {
//     return redirect()->route('login');
// });

// Routes d'authentification (login/logout)
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.submit');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
// Route protégée dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Confirmer une commande
    Route::patch('/orders/{id}/confirm', [OrderController::class, 'confirm'])
    ->name('orders.confirm');
});

// Routes d'inscription (register)
Route::get('/register', [UserController::class, 'create'])->name('users.create');
Route::post('/register', [UserController::class, 'store'])->name('users.store');

// Dashboard (protégé par authentification)
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware('auth')->name('dashboard');

// Routes pour les voitures
// Route::resource('cars', CarController::class)->middleware('auth');

Route::get('/car_dash', [CarController::class, 'index'])->name('home');



// Route de recherche
Route::get('/search', [CarController::class, 'search'])->name('cars.search');

Route::get('/create_car', [CarController::class, 'create'])->name('cars.create');
Route::post('/store_car', [CarController::class, 'store'])->name('cars.store');
Route::post('/show_car', [CarController::class, 'show'])->name('cars.show');
Route::post('/destroy_car/{id}', [CarController::class, 'destroy'])->name('cars.destroy');
Route::get('/edit_car/{id}', [CarController::class, 'edit'])->name('cars.edit');
Route::post('/update_car/{id}', [CarController::class, 'update'])->name('cars.update');
Route::get('/home_layout', function () {
    return view('Learn_Layout_Blade.home_Layout');
});


// Routes authentification Client
Route::get('/client/register', [ClientController::class, 'showRegister'])->name('client.register');
Route::post('/client/register', [ClientController::class, 'register'])->name('client.register.submit');
Route::get('/client/login', [ClientController::class, 'showLogin'])->name('client.login');
Route::post('/client/login', [ClientController::class, 'login'])->name('client.login.submit');
Route::post('/client/logout', [ClientController::class, 'logout'])->name('client.logout');
// Vérification OTP
Route::get('/client/otp',        [ClientController::class, 'showOtp'])->name('client.otp.show');
Route::post('/client/otp',       [ClientController::class, 'verifyOtp'])->name('client.otp.verify');
Route::post('/client/otp/resend',[ClientController::class, 'resendOtp'])->name('client.otp.resend');
// Route home2 protégée par le guard client
// Route::get('/home2', function () {
//     return view('client.home2');
// })->middleware('auth:client')->name('client.home');
Route::get('/', function () {
    $cars = \App\Models\Car::all();
    return view('client.home2', compact('cars'));
})->name('client.home');

Route::resource('clients', ClientController::class);
Route::resource('orders', OrderController::class);
Route::resource('factures', FactureController::class);


// Route bouton Acheter
Route::post('/checkout/{car}', [PaymentController::class, 'checkout'])
     ->middleware('auth:client')
     ->name('client.checkout');

// Route success/cancel (juste pour affichage, pas de logique ici)
Route::get('/payment/success', function () {
    return view('client.payment_success');
})->name('payment.success');

Route::get('/payment/cancel', function () {
    return view('client.payment_cancel');
})->name('payment.cancel');

// ✅ Webhook Stripe — SANS middleware auth ni CSRF
Route::post('/stripe/webhook', [PaymentController::class, 'webhook'])
     ->name('stripe.webhook');