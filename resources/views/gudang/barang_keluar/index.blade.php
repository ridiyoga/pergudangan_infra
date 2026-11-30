@include('template_atas')
@include('template_css')
<link rel="stylesheet" type="text/css" href="http://keith-wood.name/css/jquery.signature.css">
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
<main class="flex-grow-1 p-4">
    <h3 class="h3 mb-0">No. BPM</h3>
    <div class="my-3">
        <div class="shadow mb-2 p-3 table-responsive bg-white">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="hari_ini-tab" data-bs-toggle="tab" data-bs-target="#home"
                        type="button" role="tab" aria-controls="home" aria-selected="true">Hari Ini</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat"
                        type="button" role="tab" aria-controls="riwayat" aria-selected="false">Riwayat</button>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content">
                <div class="tab-pane active" id="home" role="tabpanel" aria-labelledby="hari_ini-tab"
                    tabindex="0">
                    <button id="btn_tambah_barang_keluar" type="button" class="btn btn-primary my-3"><i
                            class="bi bi-plus-circle"></i>&nbsp;Tambah</button>
                    <table id="tabel_barang_keluar" class="table" style="font-size: small;">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>No. BPM</th>
                                <th>TANGGAL KELUAR</th>
                                <th>PENGINPUT / PENGEDIT</th>
                                <th>STATUS</th>
                                <th>TANDA TANGAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane" id="riwayat" role="tabpanel" aria-labelledby="riwayat-tab" tabindex="0">
                    <div class="my-3">
                        <div class="row gy-4 align-items-end my-3">
                            <div class="col-lg-6 col-md-6col-sm-12">
                                <div class="form-floating form-floating-outline">
                                    <button type="button" id="reportrange" class="btn btn-outline-secondary w-100"
                                        style="white-space: nowrap;">
                                        <span class="fw-bold">FILTER&nbsp;DATE&nbsp;:&nbsp;</span>
                                        <span class="date_daterange"></span>
                                    </button>
                                    <input type="date" id="start_date" name="start_date" hidden value="">
                                    <input type="date" id="end_date" name="end_date" hidden value="">
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-12 col-sm-12 d-flex justify-content-end">
                                <button type="button" class="btn btn-info w-100" id="btn_filter">
                                    <i class="mdi mdi-filter-outline"></i>&nbsp;Filter
                                </button>
                            </div>
                        </div>
                        <div id="content_null">
                            <div class="alert alert-secondary" role="alert">
                                <div class="alert-content text-center">
                                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">

                                        <rect x="25" y="25" width="70" height="70" rx="8" ry="8"
                                            stroke="#CED4DA" stroke-width="2" />

                                        <path d="M35 35H85" stroke="#E6E8EB" stroke-width="1.5"
                                            stroke-linecap="round" />
                                        <path d="M35 45H75" stroke="#E6E8EB" stroke-width="1.5"
                                            stroke-linecap="round" />
                                        <path d="M35 55H85" stroke="#E6E8EB" stroke-width="1.5"
                                            stroke-linecap="round" />

                                        <path d="M40 70L80 70" stroke="#7E8A9A" stroke-width="2" stroke-dasharray="4 4"
                                            stroke-linecap="round" />
                                        <path d="M40 80L70 80" stroke="#7E8A9A" stroke-width="2" stroke-dasharray="4 4"
                                            stroke-linecap="round" />

                                    </svg>
                                    <h4 class="alert-heading text-center">Tidak Ada Data</h4>
                                    <p class="text-center">Filter Data Terlebih Dahulu</p>
                                </div>
                            </div>
                        </div>
                        <div id="table_pengadaan_div">
                            <table id="tabel_riwayat" class="table" style="font-size: small;">
                                <thead>
                                    <tr>
                                        <th>NO.</th>
                                        <th>No. BPM</th>
                                        <th>TANGGAL KELUAR</th>
                                        <th>PENGINPUT / PENGEDIT</th>
                                        <th>STATUS</th>
                                        <th>TANDA TANGAN</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
{{-- Modal Create --}}
<div class="modal fade" id="modal_barang_keluar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah No. BPM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_tambah_barang_keluar">
                    @csrf
                    <input type="hidden" id="menu_id_add" name="menu_id" value="{{ $menu_id }}">
                    <div class="mb-2">
                        <label for="no_bpm" class="form-label">No. BPM</label>
                        <input type="text" class="form-control" placeholder="No. BPM" id="no_bpm_add"
                            name="no_bpm">
                    </div>
                    <div class="mb-2">
                        <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                        <input type="date" class="form-control" id="tanggal_keluar_add" name="tanggal_keluar">
                    </div>
                    <!-- Canvas Container dengan Dashed Border & Accent Color -->
                    {{-- <div id="sig_add"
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
                    <input type="hidden" id="e" name="signature"> --}}

                    {{-- <!-- Baris Kontrol Tanda Tangan Add -->
                    <div class="d-flex justify-content-between align-items-center px-1 mb-2">
                        <span class="text-muted small" style="font-size: 0.8rem;">
                            <i class="fa-regular fa-circle-check text-success me-1"></i>Gunakan mouse untuk tanda
                            tangan
                        </span>

                        <button type="button" class="btn btn-outline-danger btn-sm" id="clear_signature_add">
                            <span class="mdi mdi-trash-can-outline"></span>
                            <span>Hapus</span>
                        </button>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn_create_barang_keluar">Simpan</button>
            </div>
        </div>
    </div>
</div>
{{-- Modal Delete --}}
<div class="modal fade" id="modal_delete_barang_keluar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus No. BPM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center">
                    <i class="bi bi-exclamation-circle-fill text-danger"></i>&nbsp;
                    <p>Apakah anda ingin menghapus data ini?</p>
                </div>
                <form id="form_delete_barang_keluar">
                    @csrf
                    <input type="hidden" id="menu_id_delete" name="menu_id" value="{{ $menu_id }}">
                    <input type="hidden" class="form-control" id="id_bpm_delete" name="id_bpm_delete">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn_delete_barang_keluar">Hapus</button>
            </div>
        </div>
    </div>
</div>
{{-- Modal Update --}}
<div class="modal fade" id="modal_update_barang_keluar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah No. BPM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_update_barang_keluar">
                    @csrf
                    <input type="hidden" id="menu_id_update" name="menu_id" value="{{ $menu_id }}">
                    <div class="mb-2">
                        <label for="no_bpm_update" class="form-label">No. BPM</label>
                        <input type="hidden" class="form-control" id="id_bpm_update" name="id_bpm_update">
                        <input type="text" class="form-control" id="no_bpm_update" name="no_bpm">
                    </div>
                    <div class="mb-2">
                        <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                        <input type="date" class="form-control" id="tanggal_keluar_update" name="tanggal_keluar">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn_update_barang_keluar">Simpan</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<!-- DataTables JS -->
<!-- Date Range Picker CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<!-- Date Range Picker JS -->
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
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
        $(document).on('click', '#btn_tambah_barang_keluar', function(e) {
            $('#modal_barang_keluar').modal('show');
        });
        $(document).on('click', '#btn_delete_datatable', function(e) {
            var id = $(this).data("id");
            $('#id_bpm_delete').val(id);
            $('#modal_delete_barang_keluar').modal('show');
        });
        $(document).on('click', '#btn_update_datatable', function(e) {
            var id = $(this).data("id");
            var no_bpm = $(this).data("no_bpm");
            var tanggal_keluar = $(this).data("tanggal_keluar");
            $('#id_bpm_update').val(id);
            $('#no_bpm_update').val(no_bpm);
            $('#tanggal_keluar_update').val(tanggal_keluar);
            $('#modal_update_barang_keluar').modal('show');
        });
        // $(document).on('click', '#btn_tambah_barang_keluar', function() {
        //     $('#signature-pad-add').removeAttr('hidden');
        //     $('#signature_add').val('');
        //     createSignaturePad.clear();
        //     let id = $(this).data('id');
        //     $('#id_tidak_keluar').val(id);
        // });

        // $('#modal_barang_keluar').on('shown.bs.modal', function() {
        //     resizeCanvas(createCanvas, createSignaturePad);
        //     console.log({
        //         width: createCanvas.width,
        //         height: createCanvas.height
        //     });
        // });
        const table = $('#tabel_barang_keluar').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            ajax: {
                url: "{{ url('/gudang/barang_keluar_dt/') }}" + '/' + "{{ $menu_id }}",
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
                    data: "no_bpm",
                    name: "no_bpm"
                },
                {
                    data: "tanggal_keluar",
                    name: "tanggal_keluar"
                },
                {
                    data: "nama_karyawan",
                    name: "nama_karyawan"
                },
                {
                    data: "status",
                    name: "status"
                },
                {
                    data: "ttd_karyawan",
                    name: "ttd_karyawan"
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
        $('#hari_ini-tab').on('click', function() {
            table.ajax.reload(null, false);
        });
        // Filter table

        const start = moment().subtract(29, 'days');
        const end = moment();

        function cb(start, end) {
            lstart = start.format('YYYY-MM-DD');
            lend = end.format('YYYY-MM-DD');
            $('#start_date').val(lstart);
            $('#end_date').val(lend);
            $('#reportrange .date_daterange').html(start.format('D MMMM YYYY') + ' - ' + end.format(
                'D MMMM YYYY'));
            // console.log(start, end);

        }

        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                    'month').endOf('month')]
            }
        }, cb);

        cb(start, end);
        $('#table_pengadaan_div').hide();
        $('#btn_filter').click(function(e) {

            $('#table_pengadaan_div').show();
            $('#content_null').empty();
            table4.ajax.reload(null, true);


        });
        var start_date = $('#start_date').val() || '';
        var end_date = $('#end_date').val() || '';
        const table4 = $('#tabel_riwayat').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,

            ajax: {
                url: "{{ url('/gudang/barang_keluar_riwayat_dt/') }}" + '/' + "{{ $menu_id }}",
                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                }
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
                    data: "no_bpm",
                    name: "no_bpm"
                },
                {
                    data: "tanggal_keluar",
                    name: "tanggal_keluar"
                },
                {
                    data: "nama_karyawan",
                    name: "nama_karyawan"
                },
                {
                    data: "status",
                    name: "status"
                },
                {
                    data: "ttd_karyawan",
                    name: "ttd_karyawan"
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

        $(document).on('click', '#btn_create_barang_keluar', function(e) {
            e.preventDefault();
            // $('#signature_add').val(
            //     createSignaturePad.isEmpty() ? '' : createSignaturePad.toDataURL()
            // );

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_create') }}",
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
                                "{{ url('/gudang/barang_keluar_detail') }}/" +
                                data
                                .id_bpm +
                                "/{{ $menu_id }}";
                        });
                    });

                    $('#form_tambah_barang_keluar')[0].reset();
                    $('#form_tambah_barang').find('select').trigger('change.select2');
                    // createSignaturePad.clear();
                    $('#modal_barang_keluar').modal('hide');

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
        $(document).on('click', '#btn_delete_barang_keluar', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_delete') }}",
                type: "POST",
                data: $('#form_delete_barang_keluar').serialize(),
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



                    $('#form_delete_barang_keluar')[0].reset();
                    $('#modal_delete_barang_keluar').modal('hide');

                    table.ajax.reload();

                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Data Berhasil Dihapus',
                        icon: 'success'
                    });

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
        $(document).on('click', '#btn_update_barang_keluar', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ url('/gudang/barang_keluar_update') }}",
                type: "POST",
                data: $('#form_update_barang_keluar').serialize(),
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
                    });

                    $('#form_update_barang_keluar')[0].reset();
                    $('#modal_update_barang_keluar').modal('hide');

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
    });
</script>
{{-- End Modal --}}

@include('template_bawah')
