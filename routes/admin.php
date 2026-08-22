<?php

use App\Http\Controllers\Admin\ManageContactController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/manage-contact', [ManageContactController::class, 'index'])->name('admin-manage-contact');
Route::get('/admin-index', [DashboardController::class, 'index'])->name('admin-dashboard');
