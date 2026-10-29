@extends('layouts.app')

@section('title', 'Tambah Artikel Solusi')

@section('content')
<div class="card p-4 bg-white shadow-sm border-0">
    <h4 class="mb-4">Tambah Artikel Baru</h4>
    <form action="{{ route('artikel.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Judul Masalah</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="Jaringan & Wi-Fi">Jaringan & Wi-Fi</option>
                <option value="Hardware">Hardware</option>
                <option value="Software">Software</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi & Langkah-langkah</label>
            <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success px-4">Simpan</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary px-4">Batal</a>
    </form>
</div>
@endsection