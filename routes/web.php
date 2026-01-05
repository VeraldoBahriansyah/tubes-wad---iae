<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\SavingGoalDepositController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\BudgetController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

<<<<<<< HEAD
=======
/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
>>>>>>> main
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthWebController::class, 'register'])->name('register.post');
});

<<<<<<< HEAD
=======
/*
|--------------------------------------------------------------------------
| AUTH (SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
>>>>>>> main
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pemasukan', PemasukanController::class);
    Route::resource('accounts', AccountController::class);
    Route::resource('pengeluaran', PengeluaranController::class);


    Route::resource('target-tabungan', SavingGoalController::class)
        ->names('saving_goals')
        ->parameters([
            'target-tabungan' => 'saving_goal',
        ]);


    Route::get('target-tabungan/{saving_goal}/tambah-tabungan', [SavingGoalDepositController::class, 'create'])
        ->name('saving_goals.deposits.create');

    Route::post('target-tabungan/{saving_goal}/tambah-tabungan', [SavingGoalDepositController::class, 'store'])
        ->name('saving_goals.deposits.store');


    Route::get('target-tabungan/export/csv', [SavingGoalController::class, 'exportCsv'])
        ->name('saving_goals.export.csv');


    Route::resource('anggaran', BudgetController::class)
        ->names('budgets')
<<<<<<< HEAD
        ->parameters(['anggaran' => 'budget']);
});
=======
        ->parameters([
            'anggaran' => 'budget',
        ]);

    // Export Pengeluaran
    Route::get('pengeluaran/export/pdf', [PengeluaranController::class, 'exportPdf'])
        ->name('pengeluaran.export.pdf');

    Route::get('pengeluaran/export/excel', [PengeluaranController::class, 'exportExcel'])
        ->name('pengeluaran.export.excel');
});
>>>>>>> main
