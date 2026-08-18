<?php

use App\Http\Controllers\Admin\ManageContactController;
use Illuminate\Support\Facades\Route;

Route::get('/manage-contact', [ManageContactController::class, 'index'])
    ->name('admin.manage-contact');