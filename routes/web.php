<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return redirect('/debtor');
});

Route::get('/debtor', [DebtorController::class, 'index']);

Route::get('/debtor/{id}', [DebtorController::class, 'show']);

Route::get('/loans', [LoanController::class, 'index']);

Route::get('/loans/{id}', [LoanController::class, 'show']);