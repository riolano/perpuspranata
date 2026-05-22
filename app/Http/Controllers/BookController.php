<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $books = $query->paginate(12);
        $categories = Book::distinct()->pluck('category');

        return view('books.catalog', [
            'books' => $books,
            'categories' => $categories,
            'search' => $request->input('search'),
            'category' => $request->input('category'),
        ]);
    }

    public function list(Request $request)
    {
        $query = Book::where('available_quantity', '>', 0);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        $books = $query->get();

        return response()->json($books);
    }
}
