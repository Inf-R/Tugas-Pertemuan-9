@extends('layouts.app')

@section('title', 'Daftar Anggota Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Daftar Anggota Perpustakaan</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                <li class="breadcrumb-item active">Anggota</li>
            </ol>
        </nav>
    </div>
    <span class="badge bg-primary fs-6 px-3 py-2">Total: {{ count($anggota_list) }} Anggota</span>
</div>

<div class="card">
    <div class="card-header bg-dark text-white py-3">
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Data Anggota</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota_list as $index => $anggota)
                    <tr>
                        <td class="ps-4">{{ $index + 1 }}</td>
                        <td><span class="badge bg-secondary">{{ $anggota['kode'] }}</span></td>
                        <td class="fw-semibold">{{ $anggota['nama'] }}</td>
                        <td><i class="bi bi-envelope me-1 text-muted"></i>{{ $anggota['email'] }}</td>
                        <td>
                            @if ($anggota['status'] == 'Aktif')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('anggota.show', $anggota['id']) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
