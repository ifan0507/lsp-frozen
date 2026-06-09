@extends('layouts.template')

@section('content')
    @include('layouts.breadcrumb')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Data Barang </h5>

                            <div class="d-flex gap-2 align-items-center">
                                <select id="filter-kategori" class="form-select form-select-sm" style="min-width: 150px;">
                                    <option value="all">Semua Kategori</option>
                                    @foreach ($categories as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
                                    @endforeach
                                </select>
                                <select id="filter-status" class="form-select form-select-sm" style="min-width: 140px;">
                                    <option value="all">Semua Status</option>
                                    <option value="0">Aktif</option>
                                    <option value="1">Non Aktif</option>
                                </select>
                                <a href="{{ route('barang-create') }}"
                                    class="btn btn-sm btn-outline-primary text-nowrap">Tambah
                                    Barang</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                        <th>Harga Jual</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($barangs as $index => $barang)
                                        <tr class="row-barang" data-kategori="{{ $barang->category?->id }}"
                                            data-status="{{ $barang->delete_at }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $barang->name }}</td>
                                            <td>{{ $barang->category?->name }}</td>
                                            <td @if ($barang->stock <= $barang->min_stock) class="text-danger fw-bold" @endif>
                                                {{ $barang->stock }}</td>
                                            <td>{{ $barang->satuan }}</td>
                                            <td>{{ number_format($barang->selling_price, 0, ',', '.') }}</td>
                                            <td>
                                                @if ($barang->delete_at == '0')
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Non Aktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($barang->delete_at == '1' && $barang->category?->delete_at == '1')
                                                    <span class="badge bg-secondary">Kategori Barang Non Aktif</span>
                                                @elseif ($barang->delete_at == '1')
                                                    <button class="btn btn-sm btn-success btn-activate"
                                                        data-id="{{ $barang->id }}">Aktifkan</button>
                                                @else
                                                    <a href="{{ route('barang-edit', $barang->id) }}"
                                                        class="btn btn-sm btn-primary btn-edit-barang">Lihat & Edit</a>
                                                    <button class="btn btn-sm btn-danger btn-decline"
                                                        data-id="{{ $barang->id }}">Non Aktifkan</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada data barang.</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>

    </section>

    <script>
        $(document).ready(function() {
            $('#filter-kategori, #filter-status').on('change', function() {

                let selectedKategori = $('#filter-kategori').val();
                let selectedStatus = $('#filter-status').val();

                $('.row-barang').each(function() {

                    let rowKategori = String($(this).data('kategori'));
                    let rowStatus = String($(this).data('status'));

                    let matchKategori = (selectedKategori === 'all' || selectedKategori ===
                        String(rowKategori));
                    let matchStatus = (selectedStatus === 'all' || selectedStatus === String(
                        rowStatus));

                    if (matchKategori && matchStatus) {
                        $(this).removeClass('d-none');
                    } else {
                        $(this).addClass('d-none');
                    }

                });
            });
            $(".btn-decline").click(function() {
                let barangId = $(this).data("id");
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Barang akan dinonaktifkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Non Aktifkan!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('barang/delete') }}/" + barangId,
                            method: "POST",
                            data: {
                                _method: "DELETE",
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Berhasil!',
                                    response.message ||
                                    'Barang berhasil dinonaktifkan.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Gagal!',
                                    xhr.responseJSON.message ||
                                    'Terjadi kesalahan saat menonaktifkan barang.',
                                    'error'
                                );
                            }
                        });
                    };
                });
            });

            $(".btn-activate").click(function() {
                let barangId = $(this).data("id");
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Barang akan diaktifkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Aktifkan!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('barang/activate') }}/" + barangId,
                            method: "POST",
                            data: {
                                _method: "PUT",
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Berhasil!',
                                    response.message ||
                                    'Barang berhasil diaktifkan.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Gagal!',
                                    xhr.responseJSON.message ||
                                    'Terjadi kesalahan saat mengaktifkan barang.',
                                    'error'
                                );
                            }
                        });
                    };
                });
            });
        });
    </script>
@endsection
