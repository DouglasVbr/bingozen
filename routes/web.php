<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rotas públicas
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rotas de autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rotas autenticadas
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Jogos
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
    Route::get('/games/{game}/data', [GameController::class, 'getGameData'])->name('games.data');
    Route::post('/games/{game}/purchase-card', [GameController::class, 'purchaseCard'])->name('games.purchase-card');

    // Perfil do usuário
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('update-profile');
        Route::get('/game-history', [UserController::class, 'gameHistory'])->name('game-history');
        Route::get('/transaction-history', [UserController::class, 'transactionHistory'])->name('transaction-history');
    });

    // Pagamentos
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/deposit', [PaymentController::class, 'showDeposit'])->name('deposit');
        Route::post('/deposit', [PaymentController::class, 'deposit']);
        Route::get('/withdraw', [PaymentController::class, 'showWithdraw'])->name('withdraw');
        Route::post('/withdraw', [PaymentController::class, 'withdraw']);
    });

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/games', [AdminController::class, 'games'])->name('games');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
        Route::post('/games/{game}/draw-number', [AdminController::class, 'drawNumber'])->name('games.draw-number');
        Route::post('/games/{game}/finish', [AdminController::class, 'finishGame'])->name('games.finish');
    });

    // Ranking
    Route::get('/ranking', [\App\Http\Controllers\RankingController::class, 'index'])->name('ranking');

    // Chat
    Route::post('/chat/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/messages', [\App\Http\Controllers\ChatController::class, 'getMessages'])->name('chat.messages');
});

