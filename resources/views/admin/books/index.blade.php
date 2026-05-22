@extends('layouts.app')

@section('title', 'Admin - Manajemen Buku')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-book-open"></i> Manajemen Buku
            </h1>
            <p class="text-muted">Tambahkan, sunting, atau hapus buku di perpustakaan.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Buku
            </a>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body">
            @if($books->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc; opacity: 0.5;"></i>
                    <p class="text-muted mt-3">Belum ada buku. Tambahkan buku baru untuk memulai.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>ISBN</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Tersedia</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->isbn }}</td>
                                    <td>{{ $book->category }}</td>
                                    <td>{{ $book->quantity }}</td>
                                    <td>{{ $book->available_quantity }}</td>
                                    <td>
                                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-secondary me-2">
                                            <i class="fas fa-edit"></i> Sunting
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus buku ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <nav class="mt-4">
                    {{ $books->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
