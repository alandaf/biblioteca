<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AcademicAreaController;

// --- AUTENTICACIÓN GOOGLE WORKSPACE ---
Route::get('/auth/google/redirect', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ZONA PÚBLICA / LECTORES (IPPilotopardo.cl) ---
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}/read', [BookController::class, 'read'])->name('books.read');

    // --- APOYO ACADÉMICO DIGITAL (Google Drive) ---
    Route::get('/apoyo-academico', [AcademicAreaController::class, 'index'])->name('academic.index');
    Route::get('/apoyo-academico/{academicArea}', [AcademicAreaController::class, 'show'])->name('academic.show');

    // --- ZONA PRIVADA / ADMINISTRADOR ---
    Route::middleware(['admin'])->group(function () {
        // Gestión de Apoyo Académico
        Route::get('/admin/apoyo-academico', [AcademicAreaController::class, 'manage'])->name('academic.manage');
        Route::get('/admin/apoyo-academico/create', [AcademicAreaController::class, 'create'])->name('academic.create');
        Route::post('/admin/apoyo-academico', [AcademicAreaController::class, 'store'])->name('academic.store');
        Route::get('/admin/apoyo-academico/{academicArea}/edit', [AcademicAreaController::class, 'edit'])->name('academic.edit');
        Route::put('/admin/apoyo-academico/{academicArea}', [AcademicAreaController::class, 'update'])->name('academic.update');
        Route::delete('/admin/apoyo-academico/{academicArea}', [AcademicAreaController::class, 'destroy'])->name('academic.destroy');

        Route::resource('authors', AuthorController::class);
        Route::resource('categories', CategoryController::class);
        
        // Rutas de Libro exclusivas para gestión
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        Route::get('import', [ImportController::class, 'index'])->name('import.index');
        Route::post('import', [ImportController::class, 'store'])->name('import.store');
        Route::get('import/sample', [ImportController::class, 'downloadSample'])->name('import.sample');

        // Gestión de Usuarios exclusivo para SuperAdmin
        Route::middleware(['superadmin'])->group(function () {
            Route::resource('users', UserController::class);
        });

        Route::resource('loans', LoanController::class);
        Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });
});

require __DIR__.'/auth.php';
