<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('authors', compact('authors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]);

        Author::create($request->all());

        return redirect('/authors')->with('success', 'Penulis berhasil ditambahkan!');
    }

    public function destroy(int $id)
{
    $author = Author::findOrFail($id);
    $author->delete();

    return redirect('/authors')->with('success', 'Data penulis berhasil dihapus!');
}
}