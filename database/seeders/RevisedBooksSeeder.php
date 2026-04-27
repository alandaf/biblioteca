<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Imports\BooksImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;

class RevisedBooksSeeder extends Seeder
{
    public function run()
    {
        $file = base_path('Base de Datos  Biblioteca - Usuarios 2025 REVISADA.xlsx');
        
        if (File::exists($file)) {
            $this->command->info('Importando catálogo revisado de libros...');
            Excel::import(new BooksImport, $file);
            $this->command->info('¡Catálogo importado con éxito!');
        } else {
            $this->command->error('No se encontró el archivo: ' . $file);
        }
    }
}
