<?php

use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\CourseDetailsController;
use App\Http\Controllers\Web\CoursesController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\IndexController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\MyCoursesController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\RegisterController;
use App\Http\Controllers\Web\SettingsController;
use App\Http\Controllers\Web\WishlistController;
use App\Http\Controllers\Web\YourCoursesController;
use Illuminate\Support\Facades\Route;

// User/Web Routes
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/courses', [CoursesController::class, 'index'])->name('courses');
Route::get('/course-details', [CourseDetailsController::class, 'index'])->name('course-details');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::get('/my-courses', [MyCoursesController::class, 'index'])->name('my-courses');
Route::get('/your-courses', [YourCoursesController::class, 'index'])->name('your-courses');

// Contact Routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');