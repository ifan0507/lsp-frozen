@extends('layouts.template')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Detail Barang: {{ $barang->name }}</h5>
                        <a href="{{ route('barang') }}" class="btn btn-sm btn-secondary">Kembali</a>
                    </div>
                </div>

                <div class="card-body mt-3">
                    <div class="row">
                        <!-- Kolom Gambar -->
                        <div class="col-md-4 mb-4 text-center">
                            @if ($barang->image)
                                <img src="{{ asset('storage/' . $barang->image) }}" alt="{{ $barang->name }}"
                                    class="img-fluid img-thumbnail rounded shadow-sm"
                                    style="max-height: 400px; width: 100%; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm"
                                    style="height: 300px; border: 2px dashed #dee2e6;">
                                    <span class="text-muted">Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>

                        <!-- Kolom Informasi Detail -->
                        <div class="col-md-8">
                            <div class="table-responsive">
                                <table class="table table-borderless table-striped">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%;">Kategori Barang</th>
                                            <td style="width: 2%;">:</td>
                                            <!-- Asumsi Anda memiliki relasi kategori di model Barang (public function kategori()) -->
                                            <td>{{ $barang->category->name ?? 'Tidak ada kategori' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nama Barang</th>
                                            <td>:</td>
                                            <td><span class="fw-bold">{{ $barang->name }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Harga Beli</th>
                                            <td>:</td>
                                            <td>Rp {{ number_format($barang->purchase_price, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Harga Jual</th>
                                            <td>:</td>
                                            <td>Rp {{ number_format($barang->selling_price, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Satuan</th>
                                            <td>:</td>
                                            <td>{{ $barang->satuan }}</td>
                                        </tr>
                                        <tr>
                                            <th>Stok Saat Ini</th>
                                            <td>:</td>
                                            <td>
                                                {{ $barang->stock }} {{ $barang->satuan }}
                                                @if ($barang->stock <= $barang->min_stock)
                                                    <span class="badge bg-danger ms-2">Stok Menipis</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Minimal Stok</th>
                                            <td>:</td>
                                            <td>{{ $barang->min_stock }} {{ $barang->satuan }}</td>
                                        </tr>
                                        <tr>
                                            <th>Berat</th>
                                            <td>:</td>
                                            <td>{{ $barang->berat ? round($barang->berat) . ' Gram/Kg' : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Lokasi Penyimpanan</th>
                                            <td>:</td>
                                            <td>{{ $barang->storage_location ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <td>:</td>
                                            <td>{{ $barang->description ?? 'Tidak ada deskripsi.' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-end mt-2">
                    <!-- Tombol Edit Opsional untuk mempermudah UX -->
                    <a href="{{ route('barang-edit', $barang->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Barang
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
