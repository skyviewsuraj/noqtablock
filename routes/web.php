<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;
use App\Livewire\SelectBranch;
use App\Livewire\Dashboard;
use App\Livewire\CreateLoadingOrder;
use App\Livewire\Customers;
use App\Livewire\Products;
use App\Livewire\Drivers;
use App\Livewire\Reports;
use App\Http\Controllers\CreditNoteController;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    Route::get('/select-branch', SelectBranch::class)->name('branch.select');
    
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/loading-orders/create', CreateLoadingOrder::class)->name('loading-orders.create');
    Route::get('/credit-notes/{order}/print', [CreditNoteController::class, 'print'])->name('credit-notes.print');
    Route::get('/customers', Customers::class)->name('customers.index');
    Route::get('/products', Products::class)->name('products.index');
    Route::get('/drivers', Drivers::class)->name('drivers.index');
    Route::get('/reports', Reports::class)->name('reports.index');
    Route::get('/branches', \App\Livewire\Branches::class)->name('branches.index');
});
