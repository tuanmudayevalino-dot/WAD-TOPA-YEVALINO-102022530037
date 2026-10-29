@extends('layouts.app')

@section('title', 'Edit Artikel Solusi')

@section('content')
<div class="card p-4 bg-white shadow-sm border-0">
    <h4 class="mb-4">Edit Artikel Solusi</h4>
    <form action="{{ route('artikel.update', $artikel->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold">Judul Masalah</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $artikel->judul) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="Jaringan & Wi-Fi" {{ $artikel->kategori == 'Jaringan & Wi-Fi' ? 'selected' : '' }}>Jaringan & Wi-Fi</option>
                <option value="Hardware" {{ $artikel->kategori == 'Hardware' ? 'selected' : '' }}>Hardware</option>
                <option value="Software" {{ $artikel->kategori == 'Software' ? 'selected' : '' }}>Software</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $artikel->penulis) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi & Langkah-langkah</label>
            <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $artikel->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary px-4">Update</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary px-4">Batal</a>
    </form>
</div>
@endsection