@extends('layouts.template')

@section('content')
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
    <section class="section dashboard">
        <div class="row">

            <div class="col-xxl-3 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Barang</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalBarang }}</h6>
                                <span class="text-muted small pt-2 ps-1">Item Terdaftar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Kategori</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-tags fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalKategori }}</h6>
                                <span class="text-muted small pt-2 ps-1">Kategori Tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Stok Menipis</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning text-dark"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-exclamation-triangle fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $stokMenipis }}</h6>
                                <span class="text-danger small pt-1 fw-bold">Butuh Restock</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-md-6">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Stok Habis</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-danger text-white"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-x-circle fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $stokHabis }}</h6>
                                <span class="text-muted small pt-2 ps-1">Item Kosong</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
