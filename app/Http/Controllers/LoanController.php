<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Reader;
use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueLoanReminder;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OverdueLoansExport;

class LoanController extends Controller
{
    // ... notify ...

    public function exportOverdue()
    {
        return Excel::download(new OverdueLoansExport, 'prestamos_vencidos_' . now()->format('d-m-Y') . '.xlsx');
    }
    // ... index, quickCreate, etc ...

    public function notify(Loan $loan)
    {
        if (!$loan->reader->email) {
            return back()->with('error', 'El lector no tiene un correo electrónico registrado.');
        }

        try {
            Mail::to($loan->reader->email)->send(new OverdueLoanReminder($loan));
            return back()->with('success', 'Se ha enviado un recordatorio por correo a ' . $loan->reader->name);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al enviar el correo: ' . $e->getMessage());
        }
    }
    public function index()
    {
        // Filtrar para que solo se vean préstamos de libros que NO sean exclusivamente digitales
        $loans = Loan::whereHas('book', function($q) {
            $q->where('type', '!=', 'digital');
        })->with(['book', 'reader'])->latest()->get();
        
        return view('loans.index', compact('loans'));
    }

    public function quickCreate(Book $book)
    {
        if ($book->type === 'digital') {
            return redirect()->route('books.index')->with('error', 'Los libros digitales no requieren registro de préstamo.');
        }
        
        if ($book->status !== 'available') {
            return redirect()->route('books.index')->with('error', 'Este libro no está disponible para préstamo.');
        }
        return view('loans.quick', compact('book'));
    }

    public function create()
    {
        // Solo libros Físicos o Mixtos que estén disponibles
        $books = Book::where('type', '!=', 'digital')
                    ->where('status', 'available')
                    ->get();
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
        
        if ($book->type === 'digital') {
            return back()->with('error', 'No se pueden realizar préstamos de libros digitales.');
        }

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
