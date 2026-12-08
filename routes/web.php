<?php
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
->name('contact.store');

Route::get('/orders/create',
    [\App\Http\Controllers\OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders',
    [\App\Http\Controllers\OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/{order:reference_number}',
    [\App\Http\Controllers\OrderController::class, 'show'])
    ->name('orders.show');

Route::redirect('/admin', '/admin/ulams');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('ulams', \App\Http\Controllers\Admin\UlamController::class)->except('show');
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order:id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
});

Route::get('/api/catalog', [\App\Http\Controllers\Api\CatalogController::class, 'index'])->name('api.catalog');
