<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;

class StatsController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $damagedBooks = Book::where('damaged_quantity', '>', 0)->count();
        $categoryCount = Category::withCount('books')->get();

        return response()->json([
            'total_books' => $totalBooks,
            'damaged_books_count' => $damagedBooks,
            'books_per_category' => $categoryCount
        ]);
    }
}