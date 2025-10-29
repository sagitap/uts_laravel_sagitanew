<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalBooks' => Book::count(),
            'totalCategories' => Category::count(),
            'totalPublishers' => Publisher::count(),
            'latestBooks' => Book::with(['category', 'publisher'])
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get(),
        ]);
    }
}
