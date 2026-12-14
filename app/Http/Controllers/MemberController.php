<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::all();

        // Jika dipanggil lewat route /api/... kirim data JSON untuk Vue.js
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Data anggota berhasil diambil',
                'data' => $members
            ]);
        }

        return view('members', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string',
        ]);

        $member = Member::create($request->all());

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Anggota berhasil ditambahkan',
                'data' => $member
            ], 201);
        }

        return redirect('/members')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function destroy(Request $request, int $id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'message' => 'Data anggota berhasil dihapus'
            ]);
        }

        return redirect('/members')->with('success', 'Data anggota berhasil dihapus!');
    }
}