@extends('layouts.app')

@section('title', 'Edit Artikel Solusi')

@section('content')
<div class="kb-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="kb-page-title">Edit Artikel Solusi</h2>
        <a href="{{ route('artikel-solusi.index') }}" class="btn btn-kb-gray btn-sm px-3">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="kb-form-box">
        <form action="{{ route('artikel-solusi.update', $artikelSolusi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Masalah</label>
                <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $artikelSolusi->judul) }}" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select" required>
                        <option value="Jaringan & Wi-Fi" @selected(old('kategori', $artikelSolusi->kategori) === 'Jaringan & Wi-Fi')>Jaringan & Wi-Fi</option>
                        <option value="Hardware" @selected(old('kategori', $artikelSolusi->kategori) === 'Hardware')>Hardware</option>
                        <option value="Software" @selected(old('kategori', $artikelSolusi->kategori) === 'Software')>Software</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" id="penulis" name="penulis" class="form-control" value="{{ old('penulis', $artikelSolusi->penulis) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi & Langkah-langkah</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $artikelSolusi->deskripsi) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-kb-primary px-4">Update</button>
                <a href="{{ route('artikel-solusi.index') }}" class="btn btn-kb-gray px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
