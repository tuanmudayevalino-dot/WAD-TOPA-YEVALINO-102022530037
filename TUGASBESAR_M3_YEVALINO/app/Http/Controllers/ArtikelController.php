<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $query = Artikel::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $artikels = $query->latest()->get();

        return view('artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('artikel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        Artikel::create($validated);

        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil ditambahkan!');
    }

    public function show(Artikel $artikel)
    {
        return view('artikel.show', compact('artikel'));
    }

    public function edit(Artikel $artikel)
    {
        return view('artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $artikel->update($validated);

        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil diperbarui!');
    }

    public function destroy(Artikel $artikel)
    {
        $artikel->delete();
        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil dihapus!');
    }
}