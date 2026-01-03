<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SavingGoalApiController;
use App\Http\Controllers\Api\SavingGoalDepositApiController;
use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\ExpenseController;

// =========================
// AUTH
// =========================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']); // POST /api/auth/register
    Route::post('/login',    [AuthController::class, 'login']);    // POST /api/auth/login

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout',  [AuthController::class, 'logout']);  // POST /api/auth/logout
        Route::get('/profile',  [AuthController::class, 'profile']); // GET  /api/auth/profile
        Route::put('/profile',  [AuthController::class, 'update']);  // PUT  /api/auth/profile
    });
});

// =========================
// PROTECTED APIs (need token)
// =========================
Route::middleware('auth:sanctum')->group(function () {

    // ===== SAVING GOALS =====
    // CRUD saving goals
    Route::get   ('/saving-goals',               [SavingGoalApiController::class, 'index']);   // list
    Route::post  ('/saving-goals',               [SavingGoalApiController::class, 'store']);   // create
    Route::get   ('/saving-goals/{saving_goal}', [SavingGoalApiController::class, 'show']);    // detail
    Route::put   ('/saving-goals/{saving_goal}', [SavingGoalApiController::class, 'update']);  // update
    Route::delete('/saving-goals/{saving_goal}', [SavingGoalApiController::class, 'destroy']); // delete

    // tambah tabungan ke saving goal tertentu
    Route::post(
        '/saving-goals/{saving_goal}/deposit',
        [SavingGoalDepositApiController::class, 'store']
    );

    // ===== INCOME (PEMASUKAN) =====
    Route::get('/income/summary', [IncomeController::class, 'summary']);          // GET  /api/income/summary
    Route::apiResource('income', IncomeController::class);                        // CRUD /api/income

    // ===== EXPENSE (PENGELUARAN) =====
    Route::get('/expense/summary', [ExpenseController::class, 'summary']);        // GET /api/expense/summary
    Route::get('/expense/by-category', [ExpenseController::class, 'byCategory']); // GET /api/expense/by-category
    Route::apiResource('expense', ExpenseController::class);                      // CRUD /api/expense
});

Route::middleware('auth:sanctum')->get('/whoami', function () {
    return response()->json([
        'auth_id' => auth()->id(),
        'user' => request()->user(),
    ]);
});

