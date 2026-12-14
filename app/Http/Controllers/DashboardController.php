<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Member;
use App\Models\Publisher;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalAuthors = Author::count();
        $totalMembers = Member::count();
        $totalPublishers = Publisher::count();
        
        // Ambil total data loan secara aman (menghindari error kolom tidak ada)
        $activeLoans = class_exists(Loan::class) ? Loan::count() : 0;
        $returnsDue = 0; // Sementara diset 0 jika belum ada kolom tanggal jatuh tempo

        return view('dashboard', compact(
            'totalBooks', 
            'totalAuthors', 
            'totalMembers', 
            'totalPublishers', 
            'activeLoans', 
            'returnsDue'
        ));
    }
}