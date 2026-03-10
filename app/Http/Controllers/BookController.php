<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Get all books
    public function index()
    {
        return Book::with('author')->get();
    }

    // Create book
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'author_id' => 'required|exists:authors,id'
        ]);

        $book = Book::create($request->all());

        return response()->json($book, 201);
    }

    // Get single book
    public function show($id)
    {
        return Book::with('author')->findOrFail($id);
    }

    // Update book
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'published_year' => 'sometimes|required|integer'
        ]);

        $book->update($request->all());

        return response()->json($book);
    }

    // Delete book
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json(['message' => 'Book deleted']);
    }
}