@extends('layouts.app')

@section('title', 'Hasil Pencarian - ' . $keyword)

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-search text-primary me-2"></i>Hasil Pencarian</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
            <li class="breadcrumb-item active">Pencarian: "{{ $keyword }}"</li>
        </ol>
    </nav>
</div>

{{-- Search Bar --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control" id="keywordInput" value="{{ $keyword }}" placeholder="Cari kategori...">
            <button class="btn btn-primary" type="button" onclick="doSearch()">Cari</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</div>

{{-- Info hasil --}}
<div class="alert {{ count($hasil) > 0 ? 'alert-success' : 'alert-warning' }} d-flex align-items-center mb-4">
    <i class="bi {{ count($hasil) > 0 ? 'bi-check-circle' : 'bi-exclamation-triangle' }} me-2 fs-5"></i>
    @if(count($hasil) > 0)
        Ditemukan <strong class="mx-1">{{ count($hasil) }}</strong> kategori untuk kata kunci
        "<strong>{{ $keyword }}</strong>"
    @else
        Tidak ditemukan kategori untuk kata kunci "<strong>{{ $keyword }}</strong>"
    @endif
</div>

{{-- Hasil --}}
@if(count($hasil) > 0)
<div class="row g-4">
    @foreach ($hasil as $kategori)
    <div class="col-md-4">
        <div class="card h-100 border-primary border-opacity-25">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-{{ $kategori['color'] }} bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                        <i class="bi {{ $kategori['icon'] }} text-{{ $kategori['color'] }} fs-4"></i>
                    </div>
                    <div>
                        {{-- Highlight keyword pada nama --}}
                        <h5 class="fw-bold mb-0">
                            {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>$1</mark>', e($kategori['nama'])) !!}
                        </h5>
                        <small class="text-muted">ID: {{ $kategori['id'] }}</small>
                    </div>
                </div>
                <p class="text-muted mb-3">
                    {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>$1</mark>', e($kategori['deskripsi'])) !!}
                </p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{ $kategori['color'] }} bg-opacity-10 text-{{ $kategori['color'] }} px-3 py-2">
                        <i class="bi bi-book me-1"></i>{{ $kategori['jumlah_buku'] }} Buku
                    </span>
                    <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-sm btn-outline-{{ $kategori['color'] }}">
                        <i class="bi bi-arrow-right me-1"></i>Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-folder-x text-muted" style="font-size:4rem;"></i>
    <h5 class="mt-3 text-muted">Tidak ada hasil yang ditemukan</h5>
    <a href="{{ route('kategori.index') }}" class="btn btn-primary mt-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Semua Kategori
    </a>
</div>
@endif
@endsection

@push('scripts')
<script>
function doSearch() {
    const keyword = document.getElementById('keywordInput').value.trim();
    if (keyword) {
        window.location.href = '/kategori/search/' + encodeURIComponent(keyword);
    }
}
document.getElementById('keywordInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') doSearch();
});
</script>
@endpush
