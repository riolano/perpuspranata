@extends('layouts.app')

@section('title', 'Denda - Perpustakaan Modern')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-exclamation-circle"></i> Daftar Denda
            </h1>
            <p class="text-muted">Lihat dan lunasi denda Anda</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="card bg-warning bg-opacity-10 border-0">
                <div class="card-body py-2">
                    <p class="mb-0 text-muted" style="font-size: 0.9rem;">Total Belum Lunas</p>
                    <h4 class="mb-0" style="color: #ffc107; font-weight: 700;">
                        Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Penalties List -->
    <div class="card border-0">
        <div class="card-body">
            @if($penalties->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: #28a745; opacity: 0.5;"></i>
                    <p class="text-muted mt-3">Tidak ada denda. Anda bebas denda!</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="font-weight: 700; color: #1a1f36;">Judul Buku</th>
                                <th style="font-weight: 700; color: #1a1f36;">Hari Terlambat</th>
                                <th style="font-weight: 700; color: #1a1f36;">Jumlah Denda</th>
                                <th style="font-weight: 700; color: #1a1f36;">Tanggal Denda</th>
                                <th style="font-weight: 700; color: #1a1f36;">Status</th>
                                <th style="font-weight: 700; color: #1a1f36;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penalties as $penalty)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ Str::limit($penalty->borrowing->book->title, 40) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $penalty->days_overdue }} hari
                                        </span>
                                    </td>
                                    <td>
                                        <strong style="color: #1a1f36; font-size: 1.1rem;">
                                            Rp {{ number_format($penalty->amount, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>{{ $penalty->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if($penalty->status === 'paid')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Lunas
                                            </span>
                                        @else
                                            <span class="badge bg-warning" style="color: #000;">
                                                <i class="fas fa-clock"></i> Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($penalty->status === 'unpaid')
                                            <form action="{{ route('penalty.pay', $penalty) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Lunasi denda ini? Rp {{ number_format($penalty->amount, 0, ',', '.') }}')">
                                                    <i class="fas fa-money-bill-wave"></i> Bayar
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted" style="font-size: 0.9rem;">Sudah Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $penalties->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
