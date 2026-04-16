<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Public Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::post('/donate', [PublicController::class, 'storeDonation'])->name('donation.store');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Donations
    Route::get('/donations', [AdminController::class, 'donations'])->name('donations.index');
    Route::patch('/donations/{donation}/accept', [AdminController::class, 'acceptDonation'])->name('donations.accept');
    Route::delete('/donations/{donation}', [AdminController::class, 'destroyDonation'])->name('donations.destroy');
    Route::get('/donations/export/pdf', [AdminController::class, 'exportDonationsPdf'])->name('donations.export.pdf');
    Route::get('/donations/export/excel', [AdminController::class, 'exportDonationsExcel'])->name('donations.export.excel');
    
    // Expenses
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    
    Route::get('/expenses', [AdminController::class, 'expenses'])->name('expenses.index');
    Route::post('/expenses', [AdminController::class, 'storeExpense'])->name('expenses.store');
    Route::get('/expenses/export/pdf', [AdminController::class, 'exportExpensesPdf'])->name('expenses.export.pdf');
    Route::get('/expenses/export/excel', [AdminController::class, 'exportExpensesExcel'])->name('expenses.export.excel');
    
    // Content
    Route::get('/sponsors', [AdminController::class, 'sponsors'])->name('sponsors.index');
    Route::post('/sponsors', [AdminController::class, 'storeSponsor'])->name('sponsors.store');
    Route::delete('/sponsors/{sponsor}', [AdminController::class, 'deleteSponsor'])->name('sponsors.destroy');
    
    Route::get('/posts', [AdminController::class, 'posts'])->name('posts.index');
    Route::post('/posts', [AdminController::class, 'storePost'])->name('posts.store');
    Route::delete('/posts/{post}', [AdminController::class, 'deletePost'])->name('posts.destroy');
});
