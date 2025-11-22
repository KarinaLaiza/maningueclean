<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Orders (público autenticado)
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    // Formulários de cotação e pedido (usuário normal)
    Route::get('/form-cotacao', [OrderController::class, 'formCotacao'])->name('form.cotacao');
    Route::get('/form-pedido', [OrderController::class, 'formPedido'])->name('form.pedido');

    // Submissões
    Route::post('/cotacao/gerar', [OrderController::class, 'gerarCotacao'])->name('cotacao.gerar');
    Route::post('/pedido/enviar', [OrderController::class, 'enviarPedido'])->name('pedido.enviar');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Rotas para o formulário de verificação do código
Route::get('/admin/verify', [AdminController::class, 'showVerifyForm'])->name('admin.verify');
Route::post('/admin/verify', [AdminController::class, 'checkCode'])->name('admin.verify.check');

// Rotas protegidas por admin + código verificado
Route::middleware(['admin', 'admin_verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('admin.order.detail');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.order.update');
});



        // Gestão de serviços
        Route::get('/services', [AdminController::class, 'services'])->name('admin.services');
        Route::post('/services/save', [AdminController::class, 'saveService'])->name('admin.services.save');
    });


require __DIR__ . '/auth.php';
