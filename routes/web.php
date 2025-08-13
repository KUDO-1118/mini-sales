<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/customers'); // ホームは顧客一覧へ

Route::resource('customers', CustomerController::class);
