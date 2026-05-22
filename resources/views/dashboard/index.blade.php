@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan Modern')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </h1>
            <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}!</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('catalog') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Pinjam Buku
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Total Buku</p>
                            <h3 class="mb-0" style="color: #0066ff; font-weight: 700;">{{ $totalBooks }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #0066ff; opacity: 0.2;">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Sedang Dipinjam</p>
                            <h3 class="mb-0" style="color: #28a745; font-weight: 700;">{{ $activeBorrowings }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #28a745; opacity: 0.2;">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Terlambat</p>
                            <h3 class="mb-0" style="color: #dc3545; font-weight: 700;">{{ $overdueBorrowings }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #dc3545; opacity: 0.2;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.9rem;">Denda Belum Lunas</p>
                            <h3 class="mb-0" style="color: #ffc107; font-weight: 700;">
                                Rp {{ number_format($unpaidPenalties, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div style="font-size: 2rem; color: #ffc107; opacity: 0.2;">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Borrowings -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0" style="color: #1a1f36; font-weight: 700;">
                        <i class="fas fa-history"></i> Peminjaman Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentBorrowings->isEmpty())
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
                                        <th style="font-weight: 700; color: #1a1f36;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBorrowings as $borrowing)
                                        <tr>
                                            <td>
                                                <strong>{{ $borrowing->book->title }}</strong>
                                            </td>
                                            <td>{{ $borrowing->book->author }}</td>
                                            <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                            <td>
                                                @if($borrowing->status === 'active')
                                                    <span class="badge bg-{{ $borrowing->isOverdue() ? 'danger' : 'success' }}">
                                                        {{ $borrowing->due_date->format('d M Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ $borrowing->return_date->format('d M Y') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($borrowing->status === 'active')
                                                    @if($borrowing->isOverdue())
                                                        <span class="badge bg-danger">Terlambat</span>
                                                    @else
                                                        <span class="badge bg-success">Aktif</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">Dikembalikan</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
