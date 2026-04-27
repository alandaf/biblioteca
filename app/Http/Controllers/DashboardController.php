<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // 1. Estadísticas Generales
        $totalBooks = Book::count();
        $totalReaders = \App\Models\Reader::count();
        $activeLoansCount = Loan::where('status', 'active')->count();
        
        $overdueLoansCount = Loan::where('status', 'active')
            ->where('due_date', '<', Carbon::today())
            ->count();

        // 2. Estado del Inventario (Gráfico Circular)
        $inventoryStats = [
            'available' => Book::where('status', 'available')->count(),
            'borrowed' => Book::where('status', 'borrowed')->count(),
            'lost' => Book::where('status', 'lost')->count(),
        ];

        // 3. Préstamos Vencidos (Alertas Críticas)
        $overdueLoans = Loan::with(['book', 'reader'])
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::today())
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // 4. Libros Más Populares
        $popularBooks = Book::select('books.id', 'books.title', 'books.cover_image', DB::raw('count(loans.id) as loans_count'))
            ->join('loans', 'books.id', '=', 'loans.book_id')
            ->groupBy('books.id', 'books.title', 'books.cover_image')
            ->orderBy('loans_count', 'desc')
            ->take(4)
            ->get();

        // 5. Categorías con Más Préstamos
        $popularCategories = Category::select('categories.name', DB::raw('count(loans.id) as loans_count'))
            ->join('books', 'categories.id', '=', 'books.category_id')
            ->join('loans', 'books.id', '=', 'loans.book_id')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('loans_count', 'desc')
            ->take(5)
            ->get();

        // 6. Préstamos Recientes
        $recentLoans = Loan::with(['book', 'reader'])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalBooks', 
            'totalReaders', 
            'activeLoansCount', 
            'overdueLoansCount', 
            'inventoryStats',
            'overdueLoans',
            'popularBooks',
            'popularCategories',
            'recentLoans'
        ));
    }
}
