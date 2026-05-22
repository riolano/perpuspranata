@extends('layouts.app')

@section('title', 'Admin - Tambah Buku')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-12">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-plus"></i> Tambah Buku Baru
            </h1>
            <p class="text-muted">Isi detail buku untuk menambah koleksi perpustakaan.</p>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body">
            <form action="{{ route('admin.books.store') }}" method="POST">
                @csrf
                <div class="row gy-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="author" value="{{ old('author') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="year_published" value="{{ old('year_published') }}" class="form-control" min="1900" max="{{ date('Y') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 0) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jumlah Tersedia</label>
                        <input type="number" name="available_quantity" value="{{ old('available_quantity', 0) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" value="{{ old('category') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12 text-end">
                        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary me-2">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Buku</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
