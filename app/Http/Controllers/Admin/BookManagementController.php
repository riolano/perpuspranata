<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookManagementController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'publisher' => 'required|string|max:255',
            'year_published' => 'required|integer|min:1900|max:'.date('Y'),
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
        ]);

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,'.$book->id,
            'publisher' => 'required|string|max:255',
            'year_published' => 'required|integer|min:1900|max:'.date('Y'),
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
        ]);
        $book->update($validated);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
