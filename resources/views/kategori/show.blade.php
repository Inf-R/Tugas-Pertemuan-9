@extends('layouts.app')

@section('title', 'Detail Kategori - ' . $kategori['nama'])

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
        <li class="breadcrumb-item active">{{ $kategori['nama'] }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- Info Kategori --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-{{ $kategori['color'] }} text-white py-3">
                <h5 class="mb-0"><i class="bi {{ $kategori['icon'] }} me-2"></i>Info Kategori</h5>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-{{ $kategori['color'] }} bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px;">
                        <i class="bi {{ $kategori['icon'] }} text-{{ $kategori['color'] }} fs-1"></i>
                    </div>
                    <h4 class="fw-bold">{{ $kategori['nama'] }}</h4>
                </div>
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">ID</td>
                        <td>: <span class="badge bg-secondary">{{ $kategori['id'] }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Deskripsi</td>
                        <td>: {{ $kategori['deskripsi'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jumlah Buku</td>
                        <td>: <span class="badge bg-{{ $kategori['color'] }}">{{ $kategori['jumlah_buku'] }} Buku</span></td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-transparent pb-4 px-4">
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Daftar Buku --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0"><i class="bi bi-book me-2"></i>Daftar Buku dalam Kategori Ini</h5>
            </div>
            <div class="card-body p-0">
                @if(count($buku_list) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($buku_list as $i => $buku)
                            <tr>
                                <td class="ps-4">{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $buku['judul'] }}</td>
                                <td><i class="bi bi-person me-1 text-muted"></i>{{ $buku['pengarang'] }}</td>
                                <td><span class="badge bg-light text-dark">{{ $buku['tahun'] }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">Belum ada buku dalam kategori ini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
