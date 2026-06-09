@extends('layouts.template')

@section('content')
    @include('layouts.breadcrumb')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Data Kategori </h5>

                            <div class="d-flex gap-2">
                                <button class="btn btn-small btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Tambah Kategori</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Kategori</th>
                                        <th>Jumlah Barang</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $index => $category)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            {{-- <td>{{ $category->kode_material }}</td> --}}
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->barang_count }}</td>
                                            <td>
                                                @if ($category->delete_at === '0')
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Non Aktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($category->delete_at == '0')
                                                    <button class="btn btn-sm btn-primary btn-edit-kategori"
                                                        data-id="{{ $category->id }}">Edit</button>
                                                    <button class="btn btn-sm btn-danger btn-decline"
                                                        data-id="{{ $category->id }}" data-name="{{ $category->name }}">Non
                                                        Aktifkan</button>
                                                @else
                                                    <button class="btn btn-sm btn-success btn-activate"
                                                        data-id="{{ $category->id }}"
                                                        data-name="{{ $category->name }}">Aktifkan</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>

    </section>
    {{-- modal create --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('kategori-barang-post') }}" id="form-kategori">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nama Kategori <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="exampleFormControlInput1" name="nama_kategori"
                                placeholder="Masukan nama kategori">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- end --}}
    {{-- modal edit --}}
    <div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKategoriLabel">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form-edit-kategori">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="mb-3">
                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="e_nama_kategori" id="edit_nama_kategori">
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-simpan">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    {{-- end --}}
    <script>
        $(document).ready(function() {

            $("#form-kategori").submit(function(e) {
                e.preventDefault();
                let form = $(this);

                let nama_kategori = $("input[name='nama_kategori']").val().trim();

                if (nama_kategori === "") {
                    Swal.fire('Oops!', 'Nama kategori wajib diisi!', 'error');
                    return;
                }
                $(".btn-simpan").prop("disabled", true).text("Menyimpan...");

                $.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: form.serialize(),
                    dataType: "json",

                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message
                            }).then(() => {
                                $("#exampleModal").modal("hide");
                                form[0].reset();
                                location.reload();
                            });
                            $(".btn-simpan").prop("disabled", false).text("Simpan");
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyimpan data.'
                            });
                            $(".btn-simpan").prop("disabled", false).text("Simpan");
                        }
                    },

                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.nama_kategori) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops!',
                                    text: errors.nama_kategori[0]
                                });
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Terjadi kesalahan pada server.'
                            });
                        }
                        $(".btn-simpan").prop("disabled", false).text("Simpan");
                    }
                });

            });

            $(document).on("click", ".btn-edit-kategori", function() {
                let id = $(this).data("id");

                $.ajax({
                    url: "/kategori-barang/" + id,
                    method: "GET",
                    success: function(res) {
                        $("#edit_id").val(res.id);
                        $("#edit_nama_kategori").val(res.name);
                        $("#modalEditKategori").modal("show");
                    }
                });
            });

            $("#form-edit-kategori").submit(function(e) {
                e.preventDefault();
                let id = $("#edit_id").val();

                let nama_kategori = $("input[name='e_nama_kategori']").val().trim();

                if (nama_kategori === "") {
                    Swal.fire('Oops!', 'Nama kategori wajib diisi!', 'error');
                    return;
                }
                $.ajax({
                    url: "/kategori-barang/update/" + id,
                    method: "PUT",
                    data: $(this).serialize(),

                    success: function(res) {
                        Swal.fire("Berhasil!", "Data berhasil diperbarui.", "success")
                            .then(() => location.reload());
                    },
                    error: function(xhr) {
                        let message = "Terjadi kesalahan.";
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            message = Object.values(errors)[0][0];
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: message,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });

            $(document).on('click', '.btn-decline', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                Swal.fire({
                    title: "Yakin Non Aktifkan?",
                    html: `Semua barang dengan kategori <strong>${name}</strong> ini juga akan dinonaktifkan.`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Dinonaktifkan!",
                    cancelButtonText: "Batal",
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: "/kategori-barang/delete/" + id,
                            type: "DELETE",
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire("Berhasil!",
                                            "Data berhasil dinonaktifkan.",
                                            "success")
                                        .then(() => location.reload());

                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Gagal",
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error!",
                                    text: xhr.responseJSON?.message ||
                                        "Terjadi kesalahan saat menghapus data."
                                });
                            }
                        });

                    }
                });
            });

            $(document).on('click', '.btn-activate', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                Swal.fire({
                    title: "Yakin Aktifkan?",
                    html: `Semua barang dengan kategori <strong>${name}</strong> ini juga akan diaktifkan.`,
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Aktifkan!",
                    cancelButtonText: "Batal",
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: "/kategori-barang/activate/" + id,
                            type: "PUT",
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire("Berhasil!",
                                            "Data berhasil diaktifkan.",
                                            "success")
                                        .then(() => location.reload());

                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Gagal",
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error!",
                                    text: xhr.responseJSON?.message ||
                                        "Terjadi kesalahan saat mengaktifkan data."
                                });
                            }
                        });

                    }
                });

            });
        });
    </script>
@endsection
