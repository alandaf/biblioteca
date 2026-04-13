<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Reader;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['book', 'reader'])->latest()->paginate(15);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        // Solo libros disponibles
        $books = Book::where('status', 'available')->get();
        $readers = Reader::all();
        return view('loans.create', compact('books', 'readers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'reader_id' => 'required|exists:readers,id',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        
        if ($book->status !== 'available') {
            return back()->with('error', 'Este libro no está disponible para préstamo.');
        }

        $validated['loan_date'] = Carbon::today();
        $validated['status'] = 'active';

        Loan::create($validated);

        // Actualizar estado del libro
        $book->update(['status' => 'borrowed']);

        return redirect()->route('loans.index')->with('success', 'Préstamo registrado con éxito.');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('error', 'Este libro ya fue devuelto.');
        }

        $loan->update([
            'return_date' => Carbon::today(),
            'status' => 'returned'
        ]);

        // Liberar el libro
        $loan->book->update(['status' => 'available']);

        return redirect()->route('loans.index')->with('success', 'Libro devuelto. Ahora está disponible en el catálogo.');
    }

    public function edit(Loan $loan)
    {
        $readers = Reader::all();
        // Solo incluimos el libro actual porque cambiarlo es mejor hacerlo eliminando y creando el préstamo
        return view('loans.edit', compact('loan', 'readers'));
    }

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'reader_id' => 'required|exists:readers,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,returned,overdue',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.index')->with('success', 'Préstamo actualizado con éxito.');
    }

    public function destroy(Loan $loan)
    {
        // Si el préstamo estaba activo, liberar el libro antes de borrar
        if ($loan->status === 'active') {
            $loan->book->update(['status' => 'available']);
        }
        
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Registro de préstamo eliminado.');
    }
}
