<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\bookController; 
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\AdminContactController;

// Admin competition routes
Route::resource('admin/competitions', \App\Http\Controllers\Admin\CompetitionController::class)->names('admin.competitions');
Route::patch('/admin/competitions/entries/{id}/winner', [\App\Http\Controllers\Admin\CompetitionController::class, 'markWinner'])->name('admin.competition.winner');
Route::patch('/admin/competitions/entries/{id}/reject', [\App\Http\Controllers\Admin\CompetitionController::class, 'rejectEntry'])->name('admin.competition.reject');
Route::get('/home2', [FrontController::class, 'home2'])->name('home2');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/author', [FrontController::class, 'author'])->name('author');
Route::get('/faq', [FrontController::class, 'faq'])->name('faq');
Route::get('/dashboard/contacts', [AdminContactController::class, 'index'])->name('contact.index');
Route::delete('/dashboard/contacts/{id}', [AdminContactController::class, 'destroy'])->name('contact.destroy');
// Frontend competition routes
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');
Route::get('/competitions/{id}', [CompetitionController::class, 'show'])->name('competitions.show');
Route::post('/competitions/{id}/submit', [CompetitionController::class, 'submit'])->name('competitions.submit')->middleware('auth');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my.orders');
Route::get('/download/{orderId}/{bookId}', [OrderController::class, 'downloadPdf'])->name('pdf.download');
Route::get('/shop', [FrontController::class, 'shop'])->name('shop');

// Frontend Home
Route::get('/', [FrontController::class, 'index']);
Route::get('/book/{id}', [FrontController::class, 'bookDetail'])->name('book.detail');

// Cart Routes (auth required)
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout', [OrderController::class, 'index'])->name('checkout.index');
    Route::get('/download/{orderId}/{bookId}', [OrderController::class, 'downloadPdf'])->name('pdf.download');
});

// Dashboard Routes (sirf admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('/dashboard/book', bookController::class);
    Route::resource('category', CategoryController::class);
    Route::get('/dashboard/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/dashboard/users/{id}/block', [UserController::class, 'toggleBlock'])->name('user.block');
    Route::get('/dashboard/users/{id}/role', [UserController::class, 'toggleRole'])->name('user.role');
    Route::delete('/dashboard/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


Route::get('/dashboard/orders', [AdminOrderController::class, 'index'])->name('order.index');
Route::get('/dashboard/orders/{id}', [AdminOrderController::class, 'show'])->name('order.show');
Route::patch('/dashboard/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('order.status');
});

require __DIR__.'/auth.php';