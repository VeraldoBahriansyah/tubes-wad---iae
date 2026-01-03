<?php

use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\SavingGoalDepositController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\BudgetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('pemasukan', PemasukanController::class);
Route::resource('accounts', AccountController::class);

Route::resource('pengeluaran', PengeluaranController::class);

Route::resource('target-tabungan', SavingGoalController::class)
    ->names('saving_goals')
    ->parameters(['target-tabungan' => 'saving_goal']);

Route::get('target-tabungan/{saving_goal}/tambah-tabungan', [SavingGoalDepositController::class, 'create'])
    ->name('saving_goals.deposits.create');

Route::post('target-tabungan/{saving_goal}/tambah-tabungan', [SavingGoalDepositController::class, 'store'])
    ->name('saving_goals.deposits.store');

Route::resource('anggaran', BudgetController::class)
    ->names('budgets')
    ->parameters(['anggaran' => 'budget']);
