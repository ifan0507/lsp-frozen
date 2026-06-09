@extends('layouts.template')

@section('content')
    <div class="row">
        <div class="col-lg-12">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Detail Stok Opname</h4>
                <a href="{{ route('stok-opname') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card mb-4 border-primary" style="border-top: 3px solid #0d6efd;">
                <div class="card-body mt-3">
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <h6 class="text-muted mb-1">Kode Opname</h6>
                            <p class="fw-bold fs-5 mb-0 text-primary">{{ $opname->kode_opname }}</p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <h6 class="text-muted mb-1">Tanggal Eksekusi</h6>
                            <p class="fw-bold mb-0">{{ \Carbon\Carbon::parse($opname->tanggal)->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <h6 class="text-muted mb-1">Dieksekusi Oleh</h6>
                            <p class="fw-bold mb-0">
                                <i class="bi bi-person-circle me-1"></i> {{ $opname->user->name ?? 'Sistem' }}
                            </p>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <h6 class="text-muted mb-1">Catatan</h6>
                            <p class="mb-0">{{ $opname->catatan ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Daftar Barang Disesuaikan</h5>
                </div>
                <div class="card-body mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="35%">Nama Barang</th>
                                    <th width="10%" class="text-center">Sistem</th>
                                    <th width="10%" class="text-center">Fisik</th>
                                    <th width="15%" class="text-center">Koreksi (Selisih)</th>
                                    <th width="25%">Keterangan Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($opname->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="fw-medium">{{ $detail->barang->name }}</td>
                                        <td class="text-center">{{ $detail->stok_sistem }}</td>
                                        <td class="text-center fw-bold">{{ $detail->stok_fisik }}</td>
                                        <td class="text-center fw-bold"">
                                            {{ $detail->selisih }}
                                        </td>
                                        <td>{{ $detail->keterangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
