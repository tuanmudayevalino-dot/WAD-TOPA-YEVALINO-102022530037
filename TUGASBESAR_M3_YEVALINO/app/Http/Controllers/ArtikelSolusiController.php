<?php

namespace App\Http\Controllers;

use App\Models\ArtikelSolusi;
use Illuminate\Http\Request;

class ArtikelSolusiController extends Controller
{
    public function index(Request $request)
    {
        $query = ArtikelSolusi::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $artikelSolusis = $query->latest()->get();

        return view('artikel_solusi.index', compact('artikelSolusis'));
    }

    public function create()
    {
        return view('artikel_solusi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        ArtikelSolusi::create($validated);

        return redirect()->route('artikel-solusi.index')
                         ->with('success', 'Artikel Solusi berhasil ditambahkan!');
    }

    public function show(ArtikelSolusi $artikelSolusi)
    {
        return view('artikel_solusi.show', compact('artikelSolusi'));
    }

    public function edit(ArtikelSolusi $artikelSolusi)
    {
        return view('artikel_solusi.edit', compact('artikelSolusi'));
    }

    public function update(Request $request, ArtikelSolusi $artikelSolusi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $artikelSolusi->update($validated);

        return redirect()->route('artikel-solusi.index')
                         ->with('success', 'Artikel Solusi berhasil diperbarui!');
    }

    public function destroy(ArtikelSolusi $artikelSolusi)
    {
        $artikelSolusi->delete();

        return redirect()->route('artikel-solusi.index')
                         ->with('success', 'Artikel Solusi berhasil dihapus!');
    }
}
