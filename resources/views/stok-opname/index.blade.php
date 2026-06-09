@extends('layouts.template')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Data Stok Opname</h5>
                    <a href="{{ route('stok-opname.create') }}" class="btn btn-sm btn-primary text-nowrap">
                        <i class="bi bi-plus-lg"></i> Tambah Stok Opname
                    </a>
                </div>

                <div class="card-body mt-3">
                    <form action="" method="GET" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Dari Tanggal</label>
                                <input type="date" class="form-control" name="start_date"
                                    value="{{ request('start_date', date('Y-m-01')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Sampai Tanggal</label>
                                <input type="date" class="form-control" name="end_date"
                                    value="{{ request('end_date', date('Y-m-t')) }}">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                                <a href="{{ route('stok-opname') }}" class="btn btn-outline-danger">
                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover mt-3">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Kode Opname</th>
                                    <th>Tanggal</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Catatan</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stokOpnames as $index => $stokOpname)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-primary">{{ $stokOpname->kode_opname }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($stokOpname->tanggal)->format('d M Y') }}</td>
                                        <td>{{ $stokOpname->user->name ?? 'Admin' }}</td>
                                        <td>{{ $stokOpname->catatan ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('stok-opname.show', $stokOpname->id) }}"
                                                class="btn btn-sm btn-info text-white">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Tidak ada data stok opname pada
                                            rentang tanggal ini.</td>
                                    </tr>
                                @endforelse


                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
