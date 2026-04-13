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

    public function downloadSample()
    {
        // Simplificado para el nuevo formato
        return response()->download(public_path('samples/biblioteca_base.xlsx'), 'plantilla_biblioteca.xlsx');
    }
}
