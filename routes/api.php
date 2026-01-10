<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SavingGoalApiController;
use App\Http\Controllers\Api\SavingGoalDepositApiController;
use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\BudgetApiController;

Route::get('/ping', function () {
    return response()->json(['ok' => true]);
});

/*
|--------------------------------------------------------------------------
| AUTH (REGISTER / LOGIN)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']); // POST /api/auth/register
    Route::post('/login',    [AuthController::class, 'login']);    // POST /api/auth/login

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout',  [AuthController::class, 'logout']);  // POST /api/auth/logout
        Route::get('/profile',  [AuthController::class, 'profile']); // GET  /api/auth/profile
        Route::put('/profile',  [AuthController::class, 'update']);  // PUT  /api/auth/profile
    });
});

/*
|--------------------------------------------------------------------------
| PROTECTED APIs (NEED TOKEN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ===== SAVING GOALS =====
    Route::get('/saving-goals', [SavingGoalApiController::class, 'index']);
    Route::post('/saving-goals', [SavingGoalApiController::class, 'store']);
    Route::apiResource('saving-goals', SavingGoalApiController::class);
    Route::get('saving-goals/{saving_goal}/progress', [SavingGoalApiController::class, 'progress']);
    Route::post('saving-goals/{saving_goal}/deposits', [SavingGoalDepositApiController::class, 'store']);

    // =========================
    // WHOAMI (DEBUG)
    // =========================
    Route::get('/whoami', function () {
        return response()->json([
            'auth_id' => auth()->id(),
            'user'    => request()->user(),
        ]);
    });

    // progress 1 goal (bisa pakai show karena sudah mengembalikan progress juga)
    Route::get('/saving-goals/{saving_goal}/progress', [SavingGoalApiController::class, 'show']);

    // kontribusi / setoran ke goal tertentu
    Route::put('/saving-goals/{saving_goal}/contribute', [SavingGoalDepositApiController::class, 'store']);

    // =========================
    // INCOME (PEMASUKAN)
    // =========================
    Route::get('/income/summary', [IncomeController::class, 'summary']); // GET /api/income/summary
    Route::apiResource('income', IncomeController::class);               // CRUD /api/income

    // =========================
    // EXPENSE (PENGELUARAN)
    // =========================
    Route::get('/expense/summary',      [ExpenseController::class, 'summary']);    // GET /api/expense/summary
    Route::get('/expense/by-category',  [ExpenseController::class, 'byCategory']); // GET /api/expense/by-category
    Route::apiResource('expense', ExpenseController::class);                       // CRUD /api/expense

    // =========================
    // DASHBOARD
    // =========================
    Route::prefix('dashboard')->group(function () {
        Route::get('/summary',                 [DashboardApiController::class, 'summary']);
        Route::get('/charts/income-expense',   [DashboardApiController::class, 'incomeExpenseChart']);
        Route::get('/charts/expense-category', [DashboardApiController::class, 'expenseCategoryChart']);
        Route::get('/budget-status',           [DashboardApiController::class, 'budgetStatus']);
        Route::get('/goals-progress',          [DashboardApiController::class, 'goalsProgress']);
    });

    // =========================
    // BUDGET
    // =========================
    Route::apiResource('budget', BudgetApiController::class);
    Route::get('/budget/{budget}/realization', [BudgetApiController::class, 'realization']);
    Route::get('/budget/status',               [BudgetApiController::class, 'status']);
});