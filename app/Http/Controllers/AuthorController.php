<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // GET /authors
    public function index()
    {
        $authors = Author::with('books')->get();
        return response()->json($authors, 200);
    }

    // POST /authors
    public function store(Request $request)
    {
        $author = Author::create($request->all());
        return response()->json([
            'message' => 'Author created successfully',
            'data' => $author
        ], 201);
    }

    // GET /authors/{id}
    public function show($id)
    {
        $author = Author::with('books')->find($id);
        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }
        return response()->json($author, 200);
    }

    // PUT /authors/{id}
    public function update(Request $request, $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }
        $author->update($request->all());
        return response()->json([
            'message' => 'Author updated successfully',
            'data' => $author
        ], 200);
    }

    // DELETE /authors/{id}
    public function destroy($id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }
        $author->delete();
        return response()->json(['message' => 'Author deleted successfully'], 200);
    }
}
