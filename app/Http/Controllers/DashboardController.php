<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        // If user is siswa, show only their own data
        if ($user->role === 'siswa') {
            $totalBooks = Item::count();
            $totalStudents = 1; // Only count themselves
            $activeLoans = Loan::where('user_id', $user->id)->where('status', 'pending')->count();
            $overdueLoans = Loan::where('user_id', $user->id)->where('status', 'overdue')->count();
            $returnedLoans = Loan::where('user_id', $user->id)->where('status', 'returned')->count();

            $recentLoans = Loan::with(['user', 'loanDetails.item'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        } else {
            // Admin can see all data
            $totalBooks = Item::count();
            $totalStudents = User::where('role', 'siswa')->count();
            $activeLoans = Loan::where('status', 'pending')->count();
            $overdueLoans = Loan::where('status', 'overdue')->count();
            $returnedLoans = Loan::where('status', 'returned')->count();

            $recentLoans = Loan::with(['user', 'loanDetails.item'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }

        return view('dashboard.index', compact(
            'totalBooks',
            'totalStudents',
            'activeLoans',
            'overdueLoans',
            'returnedLoans',
            'recentLoans'
        ));
    }
}
