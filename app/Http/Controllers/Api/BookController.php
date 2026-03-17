<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 1. Search by Title or Author
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // 2. Filter by Category Slug
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:books|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'damaged_quantity' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create($request->all());

        return response()->json([
            'message' => 'Book added to library successfully',
            'data' => $book
        ], 201);
    }

    public function show(Book $book)
    {
        return response()->json($book->load('category'));
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['message' => 'Book removed from library']);
    }

    public function borrow(Book $book)
    {
        $book->increment('borrow_count');
        
        return response()->json([
            'message' => 'Bon appétit! You have borrowed this book.',
            'borrow_count' => $book->borrow_count
        ]);
    }
}