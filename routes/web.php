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
use App\Http\Controllers\SettingController;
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
    Route::get('/books/{book}/stream', [BookController::class, 'stream'])->name('books.stream');
    Route::get('/books/{book}/cover', [BookController::class, 'cover'])->name('books.cover');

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
        Route::get('/books/{book}/label', [BookController::class, 'generateLabel'])->name('books.label');
        Route::post('/books/bulk-labels', [BookController::class, 'bulkLabels'])->name('books.bulk-labels');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        Route::get('import', [ImportController::class, 'index'])->name('import.index');
        Route::post('import', [ImportController::class, 'store'])->name('import.store');
        Route::get('import/sample', [ImportController::class, 'downloadSample'])->name('import.sample');

        // Gestión de Usuarios exclusivo para SuperAdmin
        Route::middleware(['superadmin'])->group(function () {
            Route::resource('users', UserController::class);
        });

        Route::get('/readers/search', [ReaderController::class, 'search'])->name('readers.search');
        Route::resource('readers', ReaderController::class);
        
        Route::get('/loans/quick/{book}', [LoanController::class, 'quickCreate'])->name('loans.quick');
        Route::resource('loans', LoanController::class);
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/theme', [SettingController::class, 'updateTheme'])->name('settings.theme');
        Route::post('/settings/global', [SettingController::class, 'updateGlobal'])->name('settings.global');
        Route::post('/settings/run-migrations', [SettingController::class, 'runMigrations'])->name('settings.run-migrations');
        Route::post('/settings/storage-link', [SettingController::class, 'storageLink'])->name('settings.storage-link');

        Route::post('loans/{loan}/notify', [LoanController::class, 'notify'])->name('loans.notify');
        Route::get('reports/overdue/excel', [LoanController::class, 'exportOverdue'])->name('reports.overdue.excel');
        Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });
});

require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Models\Book;
use App\Models\User;
use App\Models\Reader;
use PhpOffice\PhpSpreadsheet\IOFactory;

Route::get('/fix-database', function() {
    try {
        // 1. Ejecutar migraciones
        Artisan::call('migrate', ["--force" => true]);
        
        // 2. Limpiar todo tipo de cache
        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        
        // 3. Permisos (en caso de que estemos en Linux/Docker)
        $tempPath = storage_path('framework/cache/laravel-excel');
        if (!File::exists($tempPath)) {
            File::makeDirectory($tempPath, 0777, true, true);
        }
        @chmod(storage_path('framework/cache'), 0777);
        @chmod(storage_path('framework/sessions'), 0777);
        @chmod(storage_path('logs'), 0777);

        // 4. Diagnóstico del Excel
        $excelPath = base_path('Base de Datos  Biblioteca - Usuarios khjhjhjhk.xlsx');
        $excelReport = "No se encontró el archivo Excel en la raíz.";
        
        if (File::exists($excelPath)) {
            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($excelPath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            $totalRows = count($rows);
            $registrosUnicos = [];
            foreach ($rows as $index => $row) {
                if ($index == 0) continue; // Saltar cabecera
                $reg = trim($row[1] ?? '');
                if (!empty($reg)) {
                    $registrosUnicos[$reg] = true;
                }
            }
            
            $countUnicos = count($registrosUnicos);
            $excelReport = "<table border='1' style='border-collapse: collapse; width: 100%; font-family: sans-serif;'>
                <tr style='background: #4f46e5; color: white;'><th>Métrica</th><th>Valor</th></tr>
                <tr><td>Filas totales en Excel</td><td style='font-weight: bold;'>$totalRows</td></tr>
                <tr><td>Números de Registro Únicos</td><td style='font-weight: bold; color: green;'>$countUnicos</td></tr>
                <tr><td>Libros actualmente en BD</td><td style='font-weight: bold; color: blue;'>" . Book::count() . "</td></tr>
                <tr><td>Lectores sincronizados</td><td>" . Reader::count() . "</td></tr>
            </table>";
        }

        return "
            <body style='font-family: sans-serif; padding: 40px; line-height: 1.6;'>
                <h1 style='color: #10b981;'>✅ Sistema Optimizado y Reparado</h1>
                <div style='background: #f3f4f6; border-radius: 12px; padding: 20px; margin-bottom: 20px;'>
                    <p><strong>Acciones realizadas:</strong></p>
                    <ul>
                        <li>Migraciones ejecutadas.</li>
                        <li>Caché de vistas y sistema limpiada.</li>
                        <li>Permisos de carpetas temporales corregidos.</li>
                    </ul>
                </div>
                <h3>📊 Reporte de Diagnóstico de Datos</h3>
                $excelReport
                <hr style='margin: 30px 0;'>
                <p>Si el número de 'Registros Únicos' coincide con los 'Libros en BD', la carga fue exitosa. Si no, intenta cargar el archivo de nuevo ahora que los permisos están fijos.</p>
                <a href='" . url('/dashboard') . "' style='display: inline-block; background: #4f46e5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;'>Volver al Panel</a>
            </body>
        ";

    } catch (\Exception $e) {
        return "<h1>❌ Error Crítico</h1><pre style='background: #fee2e2; padding: 20px;'>" . $e->getMessage() . "</pre>";
    }
});
