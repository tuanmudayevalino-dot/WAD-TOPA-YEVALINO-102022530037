@extends('layouts.app')

@section('title', 'Pengelolaan Artikel Solusi')

@section('content')
<div class="kb-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="kb-page-title">Pengelolaan Artikel Solusi</h2>
        <a href="{{ route('artikel-solusi.create') }}" class="btn btn-kb-primary">Tambah Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('artikel-solusi.index') }}" method="GET" class="kb-filter-bar row g-2 mb-4">
        <div class="col-md">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari judul artikel..."
                value="{{ request('search') }}"
            >
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <option value="Jaringan & Wi-Fi" @selected(request('kategori') === 'Jaringan & Wi-Fi')>Jaringan & Wi-Fi</option>
                <option value="Hardware" @selected(request('kategori') === 'Hardware')>Hardware</option>
                <option value="Software" @selected(request('kategori') === 'Software')>Software</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-kb-primary">Cari</button>
        </div>
    </form>

    <div class="kb-table-wrapper table-responsive">
        <table class="table kb-table align-middle">
            <thead>
                <tr>
                    <th>Judul Masalah</th>
                    <th class="text-center">Kategori</th>
                    <th>Penulis</th>
                    <th>Deskripsi & Langkah-langkah</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikelSolusis as $row)
                <tr>
                    <td><strong>{{ $row->judul }}</strong></td>
                    <td class="text-center">{{ $row->kategori }}</td>
                    <td>{{ $row->penulis }}</td>
                    <td>{{ $row->deskripsi }}</td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('artikel-solusi.edit', $row->id) }}" class="btn kb-btn-edit me-1">Edit</a>
                        <form action="{{ route('artikel-solusi.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn kb-btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada artikel panduan mandiri.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
