@extends('layouts.app')

@section('title', 'Daftar Kategori Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-tags-fill text-primary me-2"></i>Daftar Kategori Buku</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Search Form --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" id="searchForm">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control" id="keywordInput" placeholder="Cari kategori...">
                <button class="btn btn-primary" type="button" onclick="doSearch()">Cari</button>
            </div>
        </form>
    </div>
</div>

{{-- Kategori Cards --}}
<div class="row g-4">
    @foreach ($kategori_list as $kategori)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-{{ $kategori['color'] }} bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                        <i class="bi {{ $kategori['icon'] }} text-{{ $kategori['color'] }} fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $kategori['nama'] }}</h5>
                        <small class="text-muted">ID: {{ $kategori['id'] }}</small>
                    </div>
                </div>
                <p class="text-muted mb-3">{{ $kategori['deskripsi'] }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{ $kategori['color'] }} bg-opacity-10 text-{{ $kategori['color'] }} px-3 py-2">
                        <i class="bi bi-book me-1"></i>{{ $kategori['jumlah_buku'] }} Buku
                    </span>
                    <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-sm btn-outline-{{ $kategori['color'] }}">
                        <i class="bi bi-arrow-right me-1"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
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
