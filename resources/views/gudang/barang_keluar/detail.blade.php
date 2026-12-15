@include('template_atas')
@include('template_css')
<style>
    .kbw-signature {
        width: 100%;
        height: 160px;
        border: 3px solid #f3e8ff !important;
        background: #ffffff;
    }

    .signature-area canvas {
        width: 100% !important;
        height: 100% !important;
    }

    /* Efek saat area tanda tangan di-hover / aktif */
    .signature-area {
        transition: all 0.25s ease-in-out;
    }

    .signature-area:hover,
    .signature-area:focus-within {
        border-color: #2563eb !important;
        /* Biru terang */
        background-color: #ffffff !important;
        /* Berubah jadi putih bersih */
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.12) !important;
        /* Glow halus */
    }
</style>
@include('sweetalert::alert')
<main class="flex-grow-1 p-2 p-sm-3 p-lg-4">
    <h3 class="h3 mb-0">Barang Keluar</h3>
    <div class="my-3">
        <div class="shadow mb-2 p-2 p-sm-3 table-responsive bg-white">
            <button id="btn_tambah_barang" type="button" class="btn btn-primary my-3"><i
                    class="bi bi-plus-circle"></i>&nbsp;Tambah</button>
            <button id="btn_tambah_ttd" type="button" class="btn btn-danger my-3"><i
                    class="bi bi-check-all"></i>&nbsp;Selesai</button>
            <table id="tabel_barang" class="table" style="font-size: small;">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA BARANG</th>
                        <th>NO. BPM</th>
                        <th>TANGGAL KELUAR</th>
                        <th>JUMLAH BARANG</th>
                        <th>SATUAN</th>
                        <th>KETERANGAN</th>
                        <th>PENGINPUT / PENGEDIT</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</main>
{{-- Modal Create --}}

<div class="modal fade" id="modal_barang" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="form_tambah_barang">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu_id }}">
                    <input type="hidden" name="id_barang_keluar" value="{{ $id_bpm }}">

                    <div class="row g-3">
                        <!-- Kolom Kiri -->
                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label for="no_bpm" class="form-label">No. BPM</label>
                                <input type="text" class="form-control" placeholder="No. BPM"
                                    value="{{ $bpm->no_bpm }}" id="no_bpm_add" name="no_bpm" readonly>
                            </div>

                            <div class="mb-2">
                                <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                                <input type="date" class="form-control" id="tanggal_keluar_add" name="tanggal_keluar"
                                    value="{{ $bpm->tanggal_keluar }}" readonly>
                            </div>
                            <div class="mb-2">
                                <label for="id_kategori_add" class="form-label">Kategori</label>
                                <select class="form-select" id="id_kategori_add" name="id_kategori">
                                    <option value=""></option>
                                    @foreach ($kategori as $kk)
                                        <option value="{{ $kk->id }}">{{ $kk->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label for="id_barang_add" class="form-label">Nama Barang</label>
                                <select class="form-select" id="id_barang_add" name="id_barang">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label for="jumlah" class="form-label">Jumlah Barang</label>
                                <input type="text" class="form-control" placeholder="Jumlah Barang" id="jumlah_add"
                                    name="jumlah">
                            </div>
                            <div class="mb-2">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" placeholder="Keterangan" id="keterangan_add" name="keterangan"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn_create_barang">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Delete --}}
<div class="modal fade" id="modal_delete_barang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center">
                    <i class="bi bi-exclamation-circle-fill text-danger"></i>&nbsp;
                    <p>Apakah anda ingin menghapus data ini?</p>
                </div>
                <form id="form_delete_barang">
                    @csrf
                    <input type="hidden" id="menu_id_delete" name="menu_id" value="{{ $menu_id }}">
                    <input type="hidden" class="form-control" id="id_barang_keluar_delete"
                        name="id_barang_keluar_delete">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn_delete_barang">Hapus</button>
            </div>
        </div>
    </div>
</div>
{{-- Modal Update --}}

<div class="modal fade" id="modal_update_barang" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="form_update_barang">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu_id }}">
                    <input type="hidden" id="id_barang_keluar_detail_update" name="id_barang_keluar_detail">

                    <div class="row g-3">

                        <!-- Kolom Kiri -->
                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label for="no_bpm_update" class="form-label">No. BPM</label>
                                <input type="text" class="form-control" placeholder="No. BPM"
                                    value="{{ $bpm->no_bpm }}" id="no_bpm_update" name="no_bpm" disabled>
                            </div>

                            <div class="mb-2">
                                <label for="tanggal_keluar_update" class="form-label">Tanggal Keluar</label>
                                <input type="date" class="form-control" id="tanggal_keluar_update"
                                    name="tanggal_keluar" disabled>
                            </div>

                            <div class="mb-2">
                                <label for="kategori_update" class="form-label">Kategori</label>
                                <input type="text" class="form-control" placeholder="Kategori"
                                    id="kategori_update" name="kategori" disabled>
                            </div>

                            <div class="mb-2">
                                <label for="nama_barang_update" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" placeholder="Nama Barang"
                                    id="nama_barang_update" name="nama_barang" disabled>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label for="jumlah_update" class="form-label">Jumlah Barang</label>
                                <input type="text" class="form-control" placeholder="Jumlah Barang"
                                    id="jumlah_update" name="jumlah">
                            </div>

                            <div class="mb-2">
                                <label for="keterangan_update" class="form-label">Keterangan</label>
                                <textarea class="form-control" placeholder="Keterangan" id="keterangan_update" name="keterangan"></textarea>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-primary" id="btn_update_barang">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal TTD --}}
<div class="modal fade" id="modal_ttd" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah No. BPM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_tambah_barang_keluar">
                    @csrf
                    <input type="hidden" id="menu_id_ttd_add" name="menu_id" value="{{ $menu_id }}">
                    <input type="hidden" id="id_bpm_add" name="id_bpm" value="{{ $bpm->id }}">

                    <!-- Canvas Container dengan Dashed Border & Accent Color -->
                    <div id="sig_add"
                        class="signature-area kbw-signature rounded-4 position-relative overflow-hidden mb-2"
                        style="width: 100%; height: 210px; border: 2px dashed #93c5fd; background-color: #f8fafc;">

                        <!-- Watermark / Petunjuk dengan Warna Cerah -->
                        <div
                            class="position-absolute top-50 start-50 translate-middle text-center pe-none user-select-none opacity-75">
                            <div
                                class="mb-2 d-inline-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm p-3 text-primary">
                                <i class="fa-solid fa-pen-nib fs-4"></i>
                            </div>
                            <p class="small mb-0 text-secondary fw-medium">Tanda tangan di area ini</p>
                        </div>

                        <!-- Canvas -->
                        <canvas id="signature-pad-add"
                            style="width:100%; height:100%; touch-action: none !important; position: relative; z-index: 2; cursor: crosshair;"
                            hidden></canvas>
                    </div>
                    <input type="hidden" id="signature_add" name="signature">

                    <!-- Baris Kontrol Tanda Tangan Add -->
                    <div class="d-flex justify-content-between align-items-center px-1 mb-2">
                        <span class="text-muted small" style="font-size: 0.8rem;">
                            <i class="fa-regular fa-circle-check text-success me-1"></i>Gunakan mouse untuk tanda
                            tangan
                        </span>

                        <button type="button" class="btn btn-outline-danger btn-sm" id="clear_signature_add">
                            <span class="mdi mdi-trash-can-outline"></span>
                            <span>Hapus</span>
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn_selesai">Simpan</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    $(document).on('input', 'input[type="text"]', function() {
        this.value = this.value.toUpperCase();
    });
    $(document).ready(function() {
        function showValidationErrors(errors) {
            Swal.fire({
                title: 'Validasi gagal',
                text: Object.values(errors).flat().join('\n'),
                icon: 'error'
            })
        }

        const createCanvas = $('#signature-pad-add')[0];
        const createSignaturePad = new SignaturePad(createCanvas);

        function resizeCanvas(canvas, signaturePad) {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            signaturePad.clear();
        }

        $('#id_kategori_add').select2({
            dropdownParent: $('#modal_barang'),
            width: '100%',
            placeholder: 'Pilih Kategori',
            allowClear: true
        });
        $('#id_barang_add').select2({
            dropdownParent: $('#modal_barang'),
            width: '100%',
            placeholder: 'Pilih Barang',
            allowClear: true
        });
        $('#id_kategori_update').select2({
            dropdownParent: $('#modal_update_barang'),
            width: '100%',
            placeholder: 'Pilih Kategori',
            allowClear: true
        });
        $('#id_barang_update').select2({
            dropdownParent: $('#modal_update_barang'),
            width: '100%',
            placeholder: 'Pilih Barang',
            allowClear: true
        });
        $('#jumlah_add').on('input', function() {
            let value = this.value.replace(/[^0-9.]/g, '');

            // Hanya satu titik desimal
            let parts = value.split('.');
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }

            // Maksimal 2 angka di belakang titik
            parts = value.split('.');
            if (parts.length === 2) {
                parts[1] = parts[1].substring(0, 2);
                value = parts.join('.');
            }

            this.value = value;
        });
        $('#jumlah_update').on('input', function() {
            let value = this.value.replace(/[^0-9.]/g, '');

            // Hanya satu titik desimal
            let parts = value.split('.');
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }

            // Maksimal 2 angka di belakang titik
            parts = value.split('.');
            if (parts.length === 2) {
                parts[1] = parts[1].substring(0, 2);
                value = parts.join('.');
            }

            this.value = value;
        });

        $('#id_kategori_add').on('change', function() {
            showSelectLoading('#id_barang_add');
            let id_kategori = $(this).val();
            console.log(id_kategori);
            let url = "{{ url('/gudang/barang_keluar_detail/get_barang') }}" + "/" + id_kategori;

            $.ajax({
                url: url,
                method: 'GET',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    hideSelectLoading('#id_barang_add');
                    $('#id_barang_add').html(response);
                    $('#id_barang_add').trigger('change.select2');
                },
                error: function(data) {
                    hideSelectLoading(
                        '#id_barang_add'
                    ); // Memastikan indikator loading tambahan juga tertutup

                    // Ambil pesan error (dengan fallback jika responseJSON/message kosong)
                    let errorMessage = data.responseJSON && data.responseJSON.message ?
                        data.responseJSON.message :
                        'Terjadi kesalahan saat mengambil data.';

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: errorMessage,
                        timer: 4200,
                        showConfirmButton: false
                    });
                }
            });
        });

        function showSelectLoading(selectId) {
            $(selectId).prop('disabled', true)
                .closest('.form-floating')
                .find('.select-loader')
                .removeClass('d-none');
        }

        function showTableLoading() {
            $('#tableLoading').removeClass('d-none');
        }

        function hideTableLoading() {
            $('#tableLoading').addClass('d-none');
        }

        function hideSelectLoading(selectId) {
            $(selectId).prop('disabled', false)
                .closest('.form-floating')
                .find('.select-loader')
                .addClass('d-none');
        }

        $(document).on('click', '#btn_tambah_barang', function(e) {
            $('#modal_barang').modal('show');
        });
        $(document).on('click', '#btn_delete_datatable', function(e) {
            var id = $(this).data("id");
            $('#id_barang_keluar_delete').val(id);
            $('#modal_delete_barang').modal('show');
        });
        $(document).on('click', '#btn_update_datatable', function(e) {
            var id = $(this).data("id");
            var tanggal_keluar = $(this).data("tanggal_keluar");
            var nama_kategori = $(this).data("nama_kategori");
            var nama_barang = $(this).data("nama_barang");
            var jumlah = $(this).data("jumlah");
            var keterangan = $(this).data("keterangan");

            $('#form_update_barang')[0].reset();
            $('#id_barang_keluar_detail_update').val(id);
            $('#tanggal_keluar_update').val(tanggal_keluar);
            $('#kategori_update').val(nama_kategori);
            $('#nama_barang_update').val(nama_barang);
            $('#jumlah_update').val(jumlah);
            $('#keterangan_update').val(keterangan);

            $('#modal_update_barang').modal('show');
        });
        const table = $('#tabel_barang').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: {
                url: "{{ url('/gudang/barang_keluar_detail_dt') }}" + '/' + '{{ $id_bpm }}',
                type: "GET"
            },
            columns: [{
                    data: "id",
                    name: "id",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "nama_barang",
                    name: "nama_barang"
                },
                {
                    data: "no_bpm",
                    name: "no_bpm"
                },
                {
                    data: "tanggal_keluar",
                    name: "tanggal_keluar"
                },
                {
                    data: "jumlah",
                    name: "jumlah"
                },
                {
                    data: "satuan",
                    name: "satuan"
                },
                {
                    data: "keterangan",
                    name: "keterangan"
                },
                {
                    data: "nama_karyawan",
                    name: "nama_karyawan"
                },
                {
                    data: "aksi",
                    name: "aksi",
                    orderable: false,
                    searchable: false
                },
            ],
            order: [
                [1, 'asc']
            ],
        });
        $(document).on('click', '#btn_create_barang', function(e) {
            e.preventDefault();
            const formData = new FormData($('#form_tambah_barang')[0]);

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_detail_create') }}",
                type: "POST",
                data: formData,
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },

                success: function(data) {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Data Berhasil Disimpan',
                        icon: 'success'
                    });

                    $('#form_tambah_barang')[0].reset();
                    $('#id_barang_add').html('<option value=""></option>');
                    $('#form_tambah_barang').find('select').trigger('change.select2');
                    $('#modal_barang').modal('hide');

                    table.ajax.reload();

                },

                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        showValidationErrors(errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Data Gagal Disimpan',
                        icon: 'error'
                    })
                }
            });
        });
        $(document).on('click', '#btn_delete_barang', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_detail_delete') }}",
                type: "POST",
                data: $('#form_delete_barang').serialize(),
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },

                success: function(data) {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Data Berhasil Dihapus',
                        icon: 'success'
                    });

                    $('#form_delete_barang')[0].reset();
                    $('#modal_delete_barang').modal('hide');

                    table.ajax.reload();
                },

                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        showValidationErrors(errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Data Gagal Dihapus',
                        icon: 'error'
                    })
                }
            });
        });
        $(document).on('click', '#btn_update_barang', function(e) {
            e.preventDefault();
            const formData = new FormData($('#form_update_barang')[0]);

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_detail_update') }}",
                type: "POST",
                data: formData,
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },

                success: function(data) {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Data Berhasil Disimpan',
                        icon: 'success'
                    });

                    $('#form_update_barang')[0].reset();
                    $('#modal_update_barang').modal('hide');

                    table.ajax.reload();

                },

                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        showValidationErrors(errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Data Gagal Disimpan',
                        icon: 'error'
                    })
                }
            });
        });
        $(document).on('click', '#btn_tambah_ttd', function(e) {
            $('#modal_ttd').modal('show');
        });
        $('#modal_ttd').on('shown.bs.modal', function() {
            $('#signature-pad-add').removeAttr('hidden');
            resizeCanvas(createCanvas, createSignaturePad);
        });
        $('#clear_signature_add').on('click', function() {
            createSignaturePad.clear();
            $('#signature_add').val('');
        });
        $(document).on('click', '#btn_selesai', function(e) {
            e.preventDefault();
            $('#signature_add').val(
                createSignaturePad.isEmpty() ? '' : createSignaturePad.toDataURL()
            );

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_detail/selesai_ttd') }}",
                type: "POST",
                data: $('#form_tambah_barang_keluar').serialize(),
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },

                success: function(data) {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Data Berhasil Disimpan',
                        icon: 'success'
                    }).then(() => {
                        table.ajax.reload(() => {
                            window.location.href =
                                "{{ url('/gudang/barang_keluar') }}/" +
                                "{{ $menu_id }}";
                        });
                    });

                    $('#form_tambah_barang_keluar')[0].reset();
                    createSignaturePad.clear();
                    $('#modal_ttd').modal('hide');

                },

                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        showValidationErrors(errors);
                        return;
                    }

                    Swal.fire({
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Data Gagal Disimpan',
                        icon: 'error'
                    })
                }
            });
        });
    });
</script>
{{-- End Modal --}}

@include('template_bawah')
