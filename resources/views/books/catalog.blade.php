@extends('layouts.app')

@section('title', 'Katalog Buku - Perpustakaan Modern')

@section('content')
<style>
    body {
        background: #eaf1fb;
        min-height: 100vh;
    }

    .catalog-page {
        position: relative;
        padding-top: 2rem;
        padding-bottom: 4rem;
        background: radial-gradient(circle at top left, rgba(255,255,255,0.9) 0%, rgba(220,232,248,0.85) 35%, rgba(234,241,251,0.7) 100%);
    }

    .catalog-page::before {
        content: '';
        position: absolute;
        top: 24%;
        left: 0;
        right: 0;
        height: 28px;
        background: repeating-linear-gradient(to right, #8b5e34 0, #8b5e34 120px, #a67c52 120px, #a67c52 140px, #8b5e34 140px, #8b5e34 260px, #a67c52 260px, #a67c52 280px);
        opacity: 0.22;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .catalog-page::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 24px;
        background: repeating-linear-gradient(to right, #8b5e34 0, #8b5e34 100px, #a67c52 100px, #a67c52 120px, #8b5e34 120px, #8b5e34 220px, #a67c52 220px, #a67c52 240px);
        opacity: 0.3;
        pointer-events: none;
    }

    .catalog-header {
        background: linear-gradient(135deg, #1a1f36 0%, #2d3561 45%, #1a1f36 100%);
        color: white;
        padding: 3rem 2rem;
        margin: -1rem -15px 2rem -15px;
        border-radius: 0 0 22px 22px;
        box-shadow: 0 12px 40px rgba(26, 31, 54, 0.28);
        position: relative;
        overflow: hidden;
    }

    .catalog-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: repeating-linear-gradient(45deg, rgba(255,255,255,0.08), rgba(255,255,255,0.08) 30px, transparent 30px, transparent 60px);
        pointer-events: none;
    }

    .catalog-header-content {
        position: relative;
        z-index: 1;
    }

    .book-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 35px rgba(29, 43, 73, 0.12);
        height: 100%;
        background: #ffffffee;
        border: 1px solid rgba(255,255,255,0.7);
        backdrop-filter: blur(10px);
    }

    .book-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 18px 50px rgba(29, 43, 73, 0.2);
    }

.book-cover {
        height: 240px;
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 1.4rem;
        background: linear-gradient(165deg, rgba(255,255,255,0.10), rgba(255,255,255,0.04)), #372f81;
        background-size: cover;
        overflow: hidden;
    }

    /* tekstur fisik background */
    .book-cover::before {
        content: '';
        position: absolute;
        inset: -30px;
        background:
            radial-gradient(circle at 20% 10%, rgba(255,255,255,0.20) 0%, transparent 35%),
            radial-gradient(circle at 80% 30%, rgba(255,255,255,0.12) 0%, transparent 45%),
            repeating-linear-gradient(90deg, rgba(255,255,255,0.06) 0 2px, transparent 2px 7px);
        opacity: 0.25;
        pointer-events: none;
        transform: rotate(-2deg);
    }

    .book-cover::after {
        content: '';
        position: absolute;
        bottom: -30px;
        left: 50%;
        width: 130%;
        height: 120px;
        background: linear-gradient(to top, rgba(0,0,0,0.28), transparent 62%);
        transform: translateX(-50%);
        pointer-events: none;
    }

    /* Mockup buku 3D */
    .book-cover-art {
        position: relative;
        width: 130px;
        height: 190px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(0,0,0,0.18);
        display: flex;
        align-items: stretch;
        justify-content: flex-start;
        padding: 0;
        background: #f7f5f0;
        transform: translateZ(0);
    }

    /* punggung/sisi buku (spine + edge) */
    .book-cover-art::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 22px;
        height: 100%;
        background:
            linear-gradient(180deg, rgba(0,0,0,0.20) 0%, rgba(0,0,0,0.06) 35%, rgba(255,255,255,0.10) 100%),
            repeating-linear-gradient(180deg, rgba(255,255,255,0.08) 0 3px, transparent 3px 9px);
        opacity: 0.9;
        z-index: 3;
        border-right: 1px solid rgba(255,255,255,0.18);
        box-shadow: inset -10px 0 18px rgba(0,0,0,0.18);
        pointer-events: none;
    }

    .book-cover-art::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 16px;
        height: 100%;
        background: linear-gradient(180deg, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.04) 55%, rgba(0,0,0,0.14) 100%);
        z-index: 3;
        pointer-events: none;
    }

    .book-cover-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 18px;
        background: #fff;
        position: relative;
        z-index: 1;
        transform: scale(1.02);
        filter: saturate(1.06) contrast(1.02);
    }

    /* grain/tekstur kertas pada bagian cover */
    .book-cover-art .book-cover-image-wrap {
        position: absolute;
        inset: 0;
        z-index: 2;
        pointer-events: none;
        background:
            radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20) 0%, transparent 40%),
            radial-gradient(circle at 70% 65%, rgba(255,255,255,0.10) 0%, transparent 45%),
            repeating-linear-gradient(90deg, rgba(0,0,0,0.03) 0 1px, transparent 1px 4px);
        mix-blend-mode: multiply;
        opacity: 0.55;
    }

    .book-cover-art .book-paper-shine {
        position: absolute;
        inset: -40px -40px -40px -40px;
        z-index: 4;
        pointer-events: none;
        background: linear-gradient(120deg, transparent 40%, rgba(255,255,255,0.22) 50%, transparent 60%);
        transform: rotate(8deg) translateX(-18px);
        opacity: 0.0;
        transition: opacity 0.25s ease;
    }

    .book-cover-label {
        flex: 1;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .book-cover-title {
        color: #1a1f36;
        font-weight: 700;
        font-size: 0.95rem;
        line-height: 1.25;
        margin-bottom: 0.75rem;
    }

    .book-cover-author {
        color: #5b5b73;
        font-size: 0.8rem;
        line-height: 1.4;
    }

    .book-cover-icon {
        position: absolute;
        top: 12px;
        right: 12px;
        font-size: 1.5rem;
        color: #667eea;
        opacity: 0.9;
    }

    .book-category-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.92);
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #373a62;
        box-shadow: 0 6px 18px rgba(24, 35, 64, 0.08);
    }

    .book-info {
        padding: 1.5rem;
    }

    .book-title {
        color: #1a1f36;
        font-weight: 800;
        font-size: 1.05rem;
        line-height: 1.45;
        min-height: 62px;
    }

    .book-meta {
        font-size: 0.9rem;
        color: #555;
        margin-bottom: 0.65rem;
    }

    .book-meta strong {
        color: #1a1f36;
        font-weight: 700;
    }

    .availability-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 1rem;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        margin: 1.1rem 0;
    }

    .availability-badge.available {
        background: #e6f4ea;
        color: #1e5f2b;
    }

    .availability-badge.unavailable {
        background: #fdecea;
        color: #7f1d1d;
    }

    .btn-pinjam {
        background: linear-gradient(135deg, #1f4ed8 0%, #8b5cf6 100%);
        border: none;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-pinjam:hover {
        transform: scale(1.02);
        box-shadow: 0 12px 25px rgba(35, 68, 150, 0.18);
    }

    .filter-section {
        background: rgba(255, 255, 255, 0.95);
        padding: 2rem;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(24, 45, 87, 0.12);
        margin-bottom: 2rem;
        border: 1px solid rgba(255,255,255,0.8);
    }

    .form-control, .form-select {
        border: 2px solid #dde0eb;
        border-radius: 14px;
        padding: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.18);
    }

    .btn-scan-barcode {
        background: linear-gradient(135deg, #1f4ed8 0%, #8b5cf6 100%);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 0.95rem 1.5rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-scan-barcode:hover {
        background: linear-gradient(135deg, #8b5cf6 0%, #1f4ed8 100%);
        transform: scale(1.02);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(255,255,255,0.95);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(24, 45, 87, 0.12);
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #bac8e5;
        margin-bottom: 1rem;
    }
</style>

<div class="catalog-page">
    <div class="container-lg" style="margin-top: 2rem; margin-bottom: 2rem;">
        <!-- Header Section -->
        <div class="catalog-header">
        <div class="catalog-header-content">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-5 mb-2" style="font-weight: 800;">
                        <i class="fas fa-book-open"></i> Katalog Buku
                    </h1>
                    <p class="lead mb-0" style="opacity: 0.95;">Jelajahi koleksi lengkap perpustakaan kami</p>
                </div>
                <div class="col-lg-4 d-flex align-items-center justify-content-lg-end mt-3 mt-lg-0">
                    <button class="btn btn-scan-barcode" data-bs-toggle="modal" data-bs-target="#barcodeModal">
                        <i class="fas fa-barcode"></i> Scan Barcode
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Search and Filter -->
    <div class="filter-section">
        <form action="{{ route('catalog') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="form-label" style="color: #1a1f36; font-weight: 600; margin-bottom: 0.8rem;">
                    <i class="fas fa-search"></i> Cari Buku
                </label>
                <input type="text" name="search" class="form-control form-control-lg" 
                       placeholder="Cari judul, pengarang, atau ISBN..." 
                       value="{{ $search }}" style="border-radius: 10px;">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="color: #1a1f36; font-weight: 600; margin-bottom: 0.8rem;">
                    <i class="fas fa-filter"></i> Kategori
                </label>
                <select name="category" class="form-select form-select-lg" style="border-radius: 10px;">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-lg w-100" style="border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; font-weight: 600;">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Books Grid -->
    @if($books->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-search"></i>
            </div>
            <h4 style="color: #1a1f36; font-weight: 700;">Tidak Ada Buku Ditemukan</h4>
            <p class="text-muted">Coba ubah pencarian atau filter kategori Anda</p>
        </div>
    @else
        <div class="row">
            @foreach($books as $book)
@php
                    $slug = Str::slug($book->title, '-');

                    // Mapping cover cepat (tanpa upload): gunakan SVG yang tersedia di public/images/book-covers/
                    // Jika slug title tidak ditemukan, fallback berdasarkan kategori.
                    $categoryFallbackMap = [
                        'Teknologi' => 'pemrograman-web-modern',
                        'Manajemen' => 'manajemen-perpustakaan',
                        'Sejarah' => 'sejarah-perpustakaan-indonesia',
                        'Psikologi' => 'psikologi-manusia',
                        'Filsafat' => 'seni-visual',
                        'Ekonomi' => 'bahasa-inggris',
                        'Komunikasi' => 'design-patterns',
                        'Kesehatan' => 'matematika-diskrit',
                    ];

                    $coverBySlug = 'images/book-covers/' . $slug . '.svg';
                    $coverSlugFileExists = file_exists(public_path($coverBySlug));

                    $fallbackKey = $categoryFallbackMap[$book->category] ?? null;
                    $coverByCategory = $fallbackKey
                        ? ('images/book-covers/' . $fallbackKey . '.svg')
                        : 'images/book-covers/default-book-cover.svg';

                    $coverFile = $coverSlugFileExists
                        ? $coverBySlug
                        : (file_exists(public_path($coverByCategory)) ? $coverByCategory : 'images/book-covers/default-book-cover.svg');
                @endphp
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="book-card">
                        <div class="book-cover" style="background: linear-gradient(135deg, 
                            @if($book->category === 'Teknologi') #667eea 0%, #764ba2 100% 
                            @elseif($book->category === 'Manajemen') #f093fb 0%, #f5576c 100%
                            @elseif($book->category === 'Sejarah') #4facfe 0%, #00f2fe 100%
                            @elseif($book->category === 'Psikologi') #43e97b 0%, #38f9d7 100%
                            @elseif($book->category === 'Filsafat') #fa709a 0%, #fee140 100%
                            @else #a8edea 0%, #fed6e3 100%
                            @endif
                        );">
                            <div class="book-category-badge">{{ $book->category }}</div>
<div class="book-cover-art">
                                <img src="{{ asset($coverFile) }}" alt="Cover {{ $book->title }}" class="book-cover-image" />
                                <div class="book-cover-image-wrap"></div>
                                <div class="book-paper-shine"></div>
                            </div>
                        </div>

                        <div class="book-info">
                            <h5 class="book-title">{{ Str::limit($book->title, 50) }}</h5>
                            <p class="book-meta">
                                <strong>✍️ Pengarang:</strong><br>{{ $book->author }}
                            </p>
                            <p class="book-meta">
                                <strong>🏢 Penerbit:</strong><br>{{ $book->publisher }}
                            </p>
                            <p class="book-meta" style="margin-bottom: 1rem;">
                                <small style="color: #999;">ISBN: {{ $book->isbn }}</small>
                            </p>

                            @if($book->available_quantity > 0)
                                <div>
                                    <span class="availability-badge available">
                                        <i class="fas fa-check-circle"></i> {{ $book->available_quantity }} Tersedia
                                    </span>
                                </div>
                                <form action="{{ route('borrow', $book) }}" method="POST" class="d-grid mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-pinjam text-white">
                                        <i class="fas fa-plus-circle"></i> Pinjam Sekarang
                                    </button>
                                </form>
                            @else
                                <div>
                                    <span class="availability-badge unavailable">
                                        <i class="fas fa-times-circle"></i> Tidak Tersedia
                                    </span>
                                </div>
                                <button class="btn btn-secondary w-100 mt-3" disabled>
                                    <i class="fas fa-pause-circle"></i> Sedang Dipinjam
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                <nav>
                    {{ $books->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    @endif
    </div>
</div>

<!-- Barcode Scanner Modal -->
<div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0;">
                <h5 class="modal-title">
                    <i class="fas fa-barcode"></i> Scan Barcode Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <div id="barcode-scanner-container" style="position: relative; width: 100%; background: #f5f5f5; border-radius: 10px; overflow: hidden; min-height: 300px; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center;">
                        <i class="fas fa-camera" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                        <p class="text-muted">Camera akan dimulai ketika Anda klik tombol di bawah</p>
                    </div>
                </div>

                <form id="barcodeForm" class="mt-3">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text" style="border-radius: 10px 0 0 10px; border: 2px solid #667eea;">
                            <i class="fas fa-barcode"></i>
                        </span>
                        <input type="text" id="barcodeInput" class="form-control" placeholder="ISBN atau masukkan barcode..." 
                               style="border: 2px solid #667eea; border-left: none; border-radius: 0 10px 10px 0; padding: 0.8rem;">
                    </div>
                </form>

                <div class="mt-3">
                    <p class="text-muted" style="font-size: 0.9rem;">
                        <i class="fas fa-info-circle"></i> Gunakan scanner barcode fisik atau ketikkan ISBN secara manual
                    </p>
                </div>
            </div>
            <div class="modal-footer border-0" style="gap: 1rem;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <button type="button" class="btn text-white" id="searchBarcodeBtn" 
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px;">
                    <i class="fas fa-search"></i> Cari Buku
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcodeInput');
    const searchBarcodeBtn = document.getElementById('searchBarcodeBtn');
    const barcodeForm = document.getElementById('barcodeForm');

    // Handle search button click
    searchBarcodeBtn.addEventListener('click', function() {
        const barcode = barcodeInput.value.trim();
        if (barcode) {
            // Get current URL parameters
            const currentUrl = new URL(window.location);
            const params = new URLSearchParams(currentUrl.search);
            
            // Set search parameter to barcode/ISBN
            params.set('search', barcode);
            
            // Redirect to search
            window.location.href = currentUrl.pathname + '?' + params.toString();
        }
    });

    // Handle Enter key in input
    barcodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchBarcodeBtn.click();
        }
    });

    // Auto-focus on modal open
    const barcodeModal = document.getElementById('barcodeModal');
    if (barcodeModal) {
        barcodeModal.addEventListener('shown.bs.modal', function() {
            barcodeInput.focus();
        });
    }
});
</script>

@endsection
