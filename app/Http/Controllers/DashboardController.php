<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $activeLoansCount = Loan::where('status', 'active')->count();
        
        $overdueLoansCount = Loan::where('status', 'active')
            ->where('due_date', '<', Carbon::today())
            ->count();

        $recentLoans = Loan::with(['book', 'reader'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBooks', 
            'totalUsers', 
            'activeLoansCount', 
            'overdueLoansCount', 
            'recentLoans'
        ));
    }
}
