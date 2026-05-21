<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Inventory\CreateMenu;
use App\Livewire\Inventory\InventoryIngredients;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\UserManagement\UserManagement;
use App\Livewire\Cashier\SalesTransactionComponent;
use App\Livewire\Branches\Branches;




/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| DASHBOARD FALLBACK
|--------------------------------------------------------------------------
*/
Route::redirect('/dashboard', '/home');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (ALL PROTECTED PAGES)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | HOME (DASHBOARD)
    |--------------------------------------------------------------------------
    */
    Route::get('/home', Dashboard::class)
        ->name('home');

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT (SUPER ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::get('/users', UserManagement::class)
        ->name('users.index');

    /*
    |--------------------------------------------------------------------------
    | INVENTORY
    |--------------------------------------------------------------------------
    */
    Route::get('/inventory/menu', CreateMenu::class)
        ->name('inventory.menu');

    Route::get('/inventory/ingredients', InventoryIngredients::class)
        ->name('inventory.ingredients');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


  /*
    |--------------------------------------------------------------------------
    | BRANCHES
    |--------------------------------------------------------------------------
    */
Route::get('/branches', Branches::class)->name('branches.index');


  /*
    |--------------------------------------------------------------------------
    | CASHIER
    |--------------------------------------------------------------------------
    */
Route::get('/transactions/sales', SalesTransactionComponent::class)
    ->name('transactions.sales');

/*




|--------------------------------------------------------------------------
| AUTH (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';