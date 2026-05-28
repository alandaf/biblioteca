<?php

namespace App\Http\Controllers;

use App\Imports\BooksImport;
use App\Imports\LoansImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        return view('imports.index');
    }

    public function store(Request $request)
    {
        @set_time_limit(300);

        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv,txt',
            'import_type' => 'required|string|in:books,loans',
        ]);

        try {
            if ($request->import_type === 'books') {
                Excel::import(new BooksImport, $request->file('import_file'));
                $message = 'Catálogo de libros importado correctamente.';
            } else {
                Excel::import(new LoansImport, $request->file('import_file'));
                $message = 'Registro de préstamos y alumnos importado correctamente.';
            }

            return redirect()->route('books.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Error en la importación: ' . $e->getMessage());
        }
    }

    public function downloadSample(Request $request)
    {
        if ($request->query('type') === 'loans') {
            $filePath = public_path('samples/plantilla_prestamos.csv');
            if (file_exists($filePath)) {
                return response()->download($filePath, 'plantilla_prestamos.csv');
            }
        }

        // Carga por defecto: libros
        $filePath = public_path('samples/biblioteca_base.xlsx');
        if (file_exists($filePath)) {
            return response()->download($filePath, 'plantilla_biblioteca.xlsx');
        }

        return back()->with('error', 'El archivo de plantilla no se encuentra disponible.');
    }
}
