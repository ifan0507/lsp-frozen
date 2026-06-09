@extends('layouts.template')

@section('content')
    <div class="pagetitle mb-4">
        <h1>Bantuan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">Panduan Sistem</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="card-title text-dark fw-bold mb-0" style="font-size: 1.1rem;">Panduan Penggunaan Sistem</h5>
                </div>

                <div class="card-body mt-3">

                    <div class="border rounded p-3 mb-3">
                        <h6 class="fw-bold mb-3 text-dark">Cara menambah barang baru</h6>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">1</span>
                            <span>Buka halaman <strong>Dashboard</strong>, klik tombol <strong>+ Tambah Barang</strong> di
                                kanan atas.</span>
                        </div>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">2</span>
                            <span>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok,
                                harga, dan lainnya.</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">3</span>
                            <span>Klik <strong>Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</span>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-3">
                        <h6 class="fw-bold mb-3 text-dark">Cara update stok barang masuk</h6>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">1</span>
                            <span>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</span>
                        </div>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">2</span>
                            <span>Klik tombol <strong>Edit</strong> pada baris barang tersebut.</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">3</span>
                            <span>Ubah nilai <strong>Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong>Simpan
                                    Barang</strong>.</span>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-3">
                        <h6 class="fw-bold mb-3 text-dark">Cara mengelola kategori</h6>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">1</span>
                            <span>Buka halaman <strong>Kategori</strong> dari navigasi atas.</span>
                        </div>
                        <div class="d-flex align-items-start mb-2">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">2</span>
                            <span>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <span class="border rounded text-center me-3 text-secondary fw-bold"
                                style="min-width: 28px; background-color: #f8f9fa;">3</span>
                            <span>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak
                                berkategori.</span>
                        </div>
                    </div>

                    <div class="border rounded p-3 mt-4" style="background-color: #fafafa;">
                        <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-info-circle me-2 fs-5"></i>
                            <span>Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong>pcs, pack, box, kg,
                                    liter</strong>, dan lain-lain.</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
