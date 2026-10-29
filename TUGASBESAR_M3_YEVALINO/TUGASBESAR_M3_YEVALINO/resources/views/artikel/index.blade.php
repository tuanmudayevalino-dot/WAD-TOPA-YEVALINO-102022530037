@extends('layouts.app')

@section('title', 'Pengelolaan Master Knowledge Base')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Pengelolaan Artikel Solusi</h2>
        <p class="text-muted">Kelola master artikel *troubleshooting* dan panduan mandiri</p>
    </div>
    <a href="{{ route('artikel.create') }}" class="btn btn-primary">+ Tambah Artikel Baru</a>
</div>

<div class="bg-white rounded shadow-sm border p-0">
    <table class="table mb-0">
        <thead class="bg-light">
            <tr>
                <th>Judul Masalah</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Deskripsi & Langkah-langkah</th>
                <th>Aksi<th>
            </tr>
        </thead>
        <tbody>
            @forelse ($artikels as $row)
            <tr>
                <td><strong>{{ $row->judul }}</strong></td>
                <td><span class="badge bg-secondary">{{ $row->kategori }}</span></td>
                <td>{{ $row->penulis }}</td>
                <td>{{ $row->deskripsi }}</td>
                <td>
                    <a href="{{ route('artikel.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('artikel.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-3">Belum ada artikel panduan mandiri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection