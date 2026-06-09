@extends('layouts.template')

@section('content')
    <div class="row">
        <div class="col-lg-12">

            @if ($keranjangs->isNotEmpty())
                <div class="card border-primary" style="border-top: 3px solid #0d6efd;">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Keranjang Opname Saat Ini</h5>
                    </div>
                    <div class="card-body mt-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">#</th>
                                        <th width="30%">Nama Barang</th>
                                        <th width="10%" class="text-center">Stok Sistem</th>
                                        <th width="10%" class="text-center">Stok Fisik</th>
                                        <th width="10%" class="text-center">Koreksi</th>
                                        <th width="25%">Keterangan</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($keranjangs as $index => $item)
                                        <tr data-id="{{ $item->id }}">
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $item->barang->name }}</td>
                                            <td class="text-center">{{ $item->barang->stock }}</td>
                                            <td>
                                                <input type="number"
                                                    class="form-control text-center update-on-enter val-fisik"
                                                    value="{{ $item->stok_fisik }}">
                                            </td>
                                            <td>
                                                <input type="number"
                                                    class="form-control text-center update-on-enter val-koreksi fw-bold text-danger"
                                                    value="{{ $item->selisih }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control update-on-enter val-keterangan"
                                                    value="{{ $item->keterangan }}" placeholder="Keterangan">
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"><i
                                                            class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Keranjang masih kosong.
                                                Silakan input barang di bawah.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end mt-3">
                            <form action="{{ route('stok-opname.store') }}" method="POST" id="form-finalize-opname">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check-circle"></i> Proses Stok Opname
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card border-primary" style="border-top: 3px solid #0d6efd;">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tambah Barang ke Keranjang</h5>
                </div>
                <div class="card-body mt-3">

                    <form action="{{ route('keranjang.store') }}" method="POST" id="form-tambah-keranjang">
                        @csrf

                        <div class="table-responsive" style="overflow: visible !important;">
                            <table class="table table-borderless align-middle">
                                <thead>
                                    <tr>
                                        <th width="30%">Cari Barang <span class="text-danger">*</span></th>
                                        <th width="15%">Fisik</th>
                                        <th width="15%">Koreksi</th>
                                        <th width="20%">Keterangan</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="dynamic-inputs">
                                    <tr class="input-row">
                                        <td class="position-relative">
                                            <input type="text" class="form-control input-search-barang"
                                                placeholder="Ketik nama barang..." autocomplete="off" required>
                                            <input type="hidden" name="barang_id[]" class="input-barang-id" required>

                                            <ul class="list-group position-absolute w-100 search-results d-none shadow-sm"
                                                style="z-index: 1050; max-height: 200px; overflow-y: auto; background-color: #ffffff; border: 1px solid #dee2e6; margin-top: 2px;">
                                            </ul>
                                        </td>

                                        <td>
                                            <input type="number" name="stok_fisik[]"
                                                class="form-control text-center input-fisik" placeholder="0">
                                        </td>
                                        <td>
                                            <input type="number" name="selisih[]"
                                                class="form-control text-center input-koreksi" placeholder="0">
                                        </td>
                                        <td>
                                            <input type="text" name="keterangan[]" class="form-control input-keterangan"
                                                placeholder="Opsional">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-add-row text-nowrap">
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end mt-3 border-top pt-3">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-cloud-arrow-up"></i> Proses Produk
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        $(document).ready(function() {

            $(document).on('keyup', '.input-search-barang', function() {
                let input = $(this);
                let tr = input.closest('tr');
                let keyword = input.val();
                let resultContainer = tr.find('.search-results');

                tr.find('.input-barang-id').val('');
                tr.find('.input-sistem').val('');

                if (keyword.length >= 2) {
                    $.ajax({
                        url: "{{ route('keranjang.search-barang') }}",
                        method: "GET",
                        data: {
                            q: keyword
                        },
                        success: function(data) {
                            resultContainer.empty().removeClass('d-none');

                            if (data.length > 0) {
                                $.each(data, function(index, barang) {
                                    let li = `
                                    <li class="list-group-item list-group-item-action search-item d-flex justify-content-between align-items-center" 
                                        style="cursor: pointer; background-color: #ffffff; border-bottom: 1px solid #eaeaea;"
                                        data-id="${barang.id}" 
                                        data-nama="${barang.name}" 
                                        data-stok="${barang.stock}">
                                        <span class="fw-medium">${barang.name}</span>
                                        <span class="badge bg-secondary text-white rounded-pill">Stok: ${barang.stock}</span>
                                    </li>
                                `;
                                    resultContainer.append(li);
                                });
                            } else {
                                resultContainer.append(
                                    '<li class="list-group-item text-muted" style="background-color: #ffffff;">Barang tidak ditemukan</li>'
                                );
                            }
                        }
                    });
                } else {
                    resultContainer.addClass('d-none').empty();
                }
            });

            $(document).on('click', '.search-item', function() {
                let tr = $(this).closest('tr');
                let id = $(this).data('id');
                let nama = $(this).data('nama');
                let stok = $(this).data('stok');

                tr.find('.input-search-barang').val(nama);
                tr.find('.input-barang-id').val(id);

                tr.find('.input-fisik').val('').focus();
                tr.find('.input-koreksi').val('');
                tr.find('.search-results').addClass('d-none').empty();
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.position-relative').length) {
                    $('.search-results').addClass('d-none');
                }
            });

            $(document).on('click', '.btn-add-row', function() {
                let newRow = $('#dynamic-inputs tr.input-row:first').clone();
                newRow.find('input').val('');
                newRow.find('select').val('');

                newRow.find('.btn-add-row')
                    .removeClass('btn-primary btn-add-row')
                    .addClass('btn-danger btn-remove-row')
                    .html('<i class="bi bi-trash"></i>');

                $('#dynamic-inputs').append(newRow);

            });

            $(document).on('click', '.btn-remove-row', function() {
                $(this).closest('tr').remove();
            });

            $(document).on('keypress', '.update-on-enter', function(e) {
                if (e.which === 13) {
                    e.preventDefault();

                    let input = $(this);
                    let tr = input.closest('tr');
                    let cartId = tr.data('id');

                    let fisi = '';
                    let koreksi = '';

                    if (input.hasClass('val-fisik')) {
                        fisik = input.val();
                    } else if (input.hasClass('val-koreksi')) {
                        koreksi = input.val();
                    } else {
                        fisik = tr.find('.val-fisik').val();
                        koreksi = tr.find('.val-koreksi').val();
                    }

                    let keterangan = tr.find('.val-keterangan').val();

                    input.css('opacity', '0.5');

                    $.ajax({
                        url: '/keranjang/update/' + cartId,
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PUT',
                            stok_fisik: fisik,
                            selisih: koreksi,
                            keterangan: keterangan
                        },
                        success: function(res) {
                            if (res.success) {
                                tr.find('.val-fisik').val(res.data.stok_fisik);
                                tr.find('.val-koreksi').val(res.data.selisih);

                                let inputKoreksi = tr.find('.val-koreksi');
                                input.css('opacity', '1');
                            }
                        },
                        error: function() {
                            input.css('opacity', '1');
                            Swal.fire('Error!', 'Gagal mengupdate data.', 'error');
                        }
                    });
                }
            });

            $('#form-finalize-opname').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil!', res.message, 'success').then(() => {
                                window.location.href = "{{ route('stok-opname') }}";
                            });
                        } else {
                            Swal.fire('Error!', res.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Gagal memproses stok opname.', 'error');
                    }
                });
            });
        });
    </script>
@endsection
