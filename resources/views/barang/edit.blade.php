@extends('layouts.template')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Edit Barang: {{ $barang->name }}</h5>
                        <a href="{{ route('barang') }}" class="btn btn-sm btn-secondary">Kembali</a>
                    </div>
                </div>

                <div class="card-body mt-3">
                    <form id="form-edit-barang" action="{{ route('barang-update', $barang->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kategori Barang <span class="text-danger">*</span></label>
                                    <select class="form-select req-input" name="kategori_id" id="kategori_id"
                                        data-name="Kategori">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $kategori)
                                            <option value="{{ $kategori->id }}"
                                                {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control req-input" name="name" id="name"
                                        value="{{ $barang->name }}" placeholder="Masukkan nama barang"
                                        data-name="Nama Barang">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control req-input" name="purchase_price"
                                        id="purchase_price" value="{{ $barang->purchase_price }}" placeholder="0"
                                        data-name="Harga Beli">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control req-input" name="selling_price"
                                        id="selling_price" value="{{ $barang->selling_price }}" placeholder="0"
                                        data-name="Harga Jual">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control req-input" name="satuan" id="satuan"
                                        value="{{ $barang->satuan }}" placeholder="Contoh: Pcs, Kg, Box" data-name="Satuan">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Stok <span class="text-danger"></span></label>
                                        <input type="number" class="form-control req-input" name="stock" id="stock"
                                            value="{{ $barang->stock }}" placeholder="0" data-name="Stok" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Min Stok <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control req-input" name="min_stock" id="min_stock"
                                            value="{{ $barang->min_stock }}" placeholder="0" data-name="Min Stok">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Berat (Gram/Kg)</label>
                                    <input type="number" step="0.01" class="form-control" name="berat" id="berat"
                                        value="{{ round($barang->berat) }}" placeholder="Masukkan berat">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Lokasi Penyimpanan</label>
                                    <input type="text" class="form-control" name="storage_location"
                                        id="storage_location" value="{{ $barang->storage_location }}"
                                        placeholder="Contoh: Rak A1">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Gambar Barang (Opsional)</label>
                                    <input type="file" class="form-control" name="image" id="image"
                                        accept="image/*">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>

                                    <div class="mt-2">
                                        @if ($barang->image)
                                            <img id="image-preview" src="{{ asset('storage/' . $barang->image) }}"
                                                alt="Preview Gambar" class="img-fluid img-thumbnail"
                                                style="max-height: 200px;">
                                        @else
                                            <img id="image-preview" src="" alt="Preview Gambar"
                                                class="img-fluid img-thumbnail d-none" style="max-height: 200px;">
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Barang</label>
                                    <textarea class="form-control" name="description" id="description" rows="3"
                                        placeholder="Tambahkan deskripsi...">{{ $barang->description }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-secondary"
                                onclick="window.history.back();">Batal</button>
                            <button type="submit" class="btn btn-primary btn-simpan">Update Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {

            $("#image").change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $("#image-preview").attr("src", event.target.result).removeClass("d-none");
                    };
                    reader.readAsDataURL(file);
                } else {
                    let existingImage = "{{ $barang->image ? asset('storage/' . $barang->image) : '' }}";
                    if (existingImage) {
                        $("#image-preview").attr("src", existingImage);
                    } else {
                        $("#image-preview").addClass("d-none").attr("src", "");
                    }
                }
            });

            $("#form-edit-barang").submit(function(e) {
                e.preventDefault();
                let form = $(this);
                let btnSimpan = $(".btn-simpan");

                let is_valid = true;
                let empty_field = '';

                $(".req-input").each(function() {
                    if ($(this).val().trim() === "") {
                        is_valid = false;
                        empty_field = $(this).data("name");
                        $(this).focus();
                        return false;
                    }
                });

                if (!is_valid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: 'Kolom ' + empty_field + ' wajib diisi!'
                    });
                    return false;
                }

                btnSimpan.prop("disabled", true).text("Memperbarui...");
                let formData = new FormData(this);

                $.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Data barang berhasil diperbarui.'
                        }).then(() => {
                            window.location.href = "{{ route('barang') }}";
                        });
                    },
                    error: function(xhr) {
                        btnSimpan.prop("disabled", false).text("Update Barang");

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let firstError = Object.values(errors)[0][0];

                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal!',
                                text: firstError
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: xhr.responseJSON?.message ||
                                    'Terjadi kesalahan pada server.'
                            });
                        }
                    }
                });
            });

        });
    </script>
@endsection
