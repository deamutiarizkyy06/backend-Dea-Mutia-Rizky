<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::all();
        return view('publishers', compact('publishers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        Publisher::create($request->all());

        return redirect('/publishers')->with('success', 'Penerbit berhasil ditambahkan!');
    }

    public function destroy(int $id)
{
    $publisher = Publisher::findOrFail($id);
    $publisher->delete();

    return redirect('/publishers')->with('success', 'Data penerbit berhasil dihapus!');
}
}