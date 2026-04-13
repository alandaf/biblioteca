<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Imports\BooksImport;
use App\Imports\LoansImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ExcelImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booksFile = base_path('Biblioteca base de datos.xlsx');
        $loansFile = base_path('REGISTRO DE PRESTAMOS BIBLIOTECA 2026.xlsx');

        if (file_exists($booksFile)) {
            $this->command->info('Importando libros...');
            Excel::import(new BooksImport, $booksFile);
            $this->command->info('Libros importados correctamente.');
        } else {
            $this->command->error('No se encontró el archivo de libros: ' . $booksFile);
        }

        if (file_exists($loansFile)) {
            $this->command->info('Importando préstamos...');
            Excel::import(new LoansImport, $loansFile);
            $this->command->info('Préstamos importados correctamente.');
        } else {
            $this->command->error('No se encontró el archivo de préstamos: ' . $loansFile);
        }
    }
}
