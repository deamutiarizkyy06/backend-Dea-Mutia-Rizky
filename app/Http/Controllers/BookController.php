<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan daftar buku (HTML untuk web & JSON untuk API Vue.js)
    public function index(Request $request)
    {
        $books = Book::with(['author', 'publisher'])->get();

        // Jika dipanggil lewat route /api/... kirim data JSON
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Data buku berhasil diambil',
                'data' => $books
            ]);
        }

        $authors = Author::all();
        $publishers = Publisher::all();
        
        return view('books', compact('books', 'authors', 'publishers'));
    }

    // Menyimpan data buku baru ke database MySQL
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'isbn' => 'required|string|unique:books,isbn',
            'published_year' => 'required|integer',
        ]);

        $book = Book::create([
            'title' => $request->title,
            'category' => $request->category,
            'isbn' => $request->isbn,
            'published_year' => $request->published_year,
            'author_id' => $request->author_id,
            'publisher_id' => $request->publisher_id,
        ]);

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Buku berhasil ditambahkan',
                'data' => $book
            ], 201);
        }

        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan!');
    }
}