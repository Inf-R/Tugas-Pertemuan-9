@extends('layouts.app')

@section('title', 'Detail Anggota - ' . $anggota['nama'])

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-person-badge-fill text-primary me-2"></i>Detail Anggota</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
            <li class="breadcrumb-item active">{{ $anggota['nama'] }}</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-dark text-white py-3 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" style="width:42px;height:42px;font-size:1.2rem;">
                    <i class="bi bi-person-fill text-white"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $anggota['nama'] }}</h5>
                    <small class="text-muted">{{ $anggota['kode'] }}</small>
                </div>
            </div>
            <div class="card-body p-4">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted fw-semibold" style="width:160px">
                            <i class="bi bi-hash me-2"></i>Kode Anggota
                        </td>
                        <td>: <span class="badge bg-secondary fs-6">{{ $anggota['kode'] }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-person me-2"></i>Nama Lengkap
                        </td>
                        <td>: {{ $anggota['nama'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-envelope me-2"></i>Email
                        </td>
                        <td>: {{ $anggota['email'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-telephone me-2"></i>Telepon
                        </td>
                        <td>: {{ $anggota['telepon'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-geo-alt me-2"></i>Alamat
                        </td>
                        <td>: {{ $anggota['alamat'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-activity me-2"></i>Status
                        </td>
                        <td>:
                            @if ($anggota['status'] == 'Aktif')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-transparent pt-0 pb-4 px-4">
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
