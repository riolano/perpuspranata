@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - Perpustakaan Modern')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-history"></i> Riwayat Peminjaman
            </h1>
            <p class="text-muted">Kelola semua peminjaman Anda</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('catalog') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Pinjam Buku
            </a>
        </div>
    </div>

    <!-- Borrowing List -->
    <div class="card border-0">
        <div class="card-body">
            @if($borrowings->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc; opacity: 0.5;"></i>
                    <p class="text-muted mt-3">Belum ada riwayat peminjaman</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="font-weight: 700; color: #1a1f36;">Judul Buku</th>
                                <th style="font-weight: 700; color: #1a1f36;">Pengarang</th>
                                <th style="font-weight: 700; color: #1a1f36;">Tanggal Peminjaman</th>
                                <th style="font-weight: 700; color: #1a1f36;">Batas Pengembalian</th>
                                <th style="font-weight: 700; color: #1a1f36;">Tanggal Pengembalian</th>
                                <th style="font-weight: 700; color: #1a1f36;">Status</th>
                                <th style="font-weight: 700; color: #1a1f36;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowings as $borrowing)
                                <tr>
                                    <td><strong>{{ Str::limit($borrowing->book->title, 40) }}</strong></td>
                                    <td>{{ $borrowing->book->author }}</td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $borrowing->isOverdue() && $borrowing->status === 'active' ? 'danger' : 'info' }}">
                                            {{ $borrowing->due_date->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($borrowing->return_date)
                                            {{ $borrowing->return_date->format('d M Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($borrowing->status === 'active')
                                            @if($borrowing->isOverdue())
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-circle"></i> Terlambat {{ $borrowing->getDaysOverdue() }} hari
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle"></i> Aktif
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-check-double"></i> Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($borrowing->status === 'active')
                                            <form action="{{ route('return', $borrowing) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning" 
                                                        onclick="return confirm('Kembalikan buku ini?')">
                                                    <i class="fas fa-undo"></i> Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted" style="font-size: 0.9rem;">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $borrowings->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
