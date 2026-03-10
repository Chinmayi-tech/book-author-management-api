<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // Get all authors
    public function index()
    {
        return Author::with('books')->get();
    }

    // Create new author
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email'
        ]);

        $author = Author::create($request->all());

        return response()->json($author, 201);
    }

    // Get single author
    public function show($id)
    {
        return Author::with('books')->findOrFail($id);
    }

    // Update author
    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email'
        ]);

        $author->update($request->all());

        return response()->json($author);
    }

    // Delete author
    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted']);
    }
}