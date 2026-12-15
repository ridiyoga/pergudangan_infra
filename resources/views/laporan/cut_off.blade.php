@include('template_atas')
@include('template_css')
@include('sweetalert::alert')
<main class="flex-grow-1 p-4">
    <h3 class="h3 mb-0">Cut Off Bulanan</h3>
    <div class="my-3">
        <div class="shadow mb-2 p-3 table-responsive bg-white">
            <div class="my-3">
                <div class="row g-3 align-items-end my-3">
                    <div class="col-lg-3 col-md-6">
                        <label for="id_kategori_add" class="form-label">Kategori</label>
                        <select class="form-select" id="id_kategori_add" name="id_kategori">
                            <option value=""></option>
                            @foreach ($kategori as $kk)
                                <option value="{{ $kk->id }}">{{ $kk->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="id_barang_add" class="form-label">Nama Barang</label>
                        <select class="form-select" id="id_barang_add" name="id_barang">
                            <option value=""></option>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-8">
                        <label for="reportrange" class="form-label">Rentang Tanggal</label>
                        <button type="button" id="reportrange" class="btn btn-outline-secondary w-100 text-nowrap">
                            <span class="date_daterange"></span>
                        </button>
                        <input type="date" id="start_date" name="start_date" hidden value="">
                        <input type="date" id="end_date" name="end_date" hidden value="">
                    </div>

                    <div class="col-lg-2 col-md-4">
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

                                <path d="M35 35H85" stroke="#E6E8EB" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M35 45H75" stroke="#E6E8EB" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M35 55H85" stroke="#E6E8EB" stroke-width="1.5" stroke-linecap="round" />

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
            </div>
        </div>
        <div id="table_cut_off_div">
            <div class="shadow mb-2 p-3 table-responsive bg-white">
                <div id="button_excel"></div>

            </div>
            <h3 class="h3 mb-0 py-3">Barang Masuk</h3>
            <div class="shadow mb-2 p-3 table-responsive bg-white">
                <div class="my-3">
                    <table id="tabel_masuk" class="table" style="font-size: small;">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA BARANG</th>
                                <th>KODE BARANG</th>
                                <th>NO. BAPB</th>
                                <th>TANGGAL MASUK</th>
                                <th>KETERANGAN</th>
                                <th>PENGINPUT / PENGEDIT</th>
                                <th>SATUAN</th>
                                <th>JUMLAH BARANG</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="8" class="text-end">TOTAL</th>
                                <th id="total_masuk" class="text-end">0</th>
                                <th colspan="6"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <h3 class="h3 mb-0 py-3">Barang Keluar</h3>
            <div class="shadow mb-2 p-3 table-responsive bg-white">
                <div class="my-3">
                    <table id="tabel_keluar" class="table" style="font-size: small;">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA BARANG</th>
                                <th>KODE BARANG</th>
                                <th>NO. BPM</th>
                                <th>TANGGAL KELUAR</th>
                                <th>KETERANGAN</th>
                                <th>PENGINPUT / PENGEDIT</th>
                                <th>SATUAN</th>
                                <th>JUMLAH BARANG</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="8" class="text-end">TOTAL</th>
                                <th id="total_keluar" class="text-end">0</th>
                                <th colspan="6"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <h3 class="h3 mb-0 py-3">Total Periode Lalu</h3>
            <div class="shadow mb-2 p-3 table-responsive bg-white">
                <div class="my-3">
                    <table id="tabel_selisih_lalu" class="table"
                        style="font-size: small; table-layout: fixed; width: 100%;">
                        <colgroup>
                            <col style="width: 8%;">
                            <col style="width: 62%;">
                            <col style="width: 30%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">NO.</th>
                                <th>NAMA</th>
                                <th class="text-end">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td>MASUK PERIODE LALU</td>
                                <td id="masuk_periode_lalu" class="text-end text-nowrap"></td>
                            </tr>
                            <tr>
                                <td class="text-center">2</td>
                                <td>KELUAR PERIODE LALU</td>
                                <td id="keluar_periode_lalu" class="text-end text-nowrap"></td>
                            </tr>
                            <tr>
                                <td class="text-center">3</td>
                                <td>SELISIH PERIODE LALU</td>
                                <td id="selisih_periode_lalu" class="text-end text-nowrap"></td>
                            </tr>
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">TOTAL</th>
                                <th id="total_keluar" class="text-end">0</th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot> --}}
                    </table>
                </div>
            </div>
            <h3 class="h3 mb-0 py-3">Total Periode Sekarang</h3>
            <div class="shadow mb-2 p-3 table-responsive bg-white">
                <div class="my-3">
                    <table id="tabel_selisih_sekarang" class="table"
                        style="font-size: small; table-layout: fixed; width: 100%;">
                        <colgroup>
                            <col style="width: 8%;">
                            <col style="width: 62%;">
                            <col style="width: 30%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">NO.</th>
                                <th>NAMA</th>
                                <th class="text-end">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td>MASUK PERIODE SEKARANG</td>
                                <td id="masuk_periode_sekarang" class="text-end text-nowrap"></td>
                            </tr>
                            <tr>
                                <td class="text-center">2</td>
                                <td>KELUAR PERIODE SEKARANG</td>
                                <td id="keluar_periode_sekarang" class="text-end text-nowrap"></td>

                            </tr>
                            <tr>
                                <td class="text-center">3</td>
                                <td>SELISIH PERIODE SEKARANG</td>
                                <td id="selisih_periode_sekarang" class="text-end text-nowrap"></td>
                            </tr>
                            <tr>
                                <td class="text-center">4</td>
                                <td>SELISIH PERIODE LALU</td>
                                <td id="selisih_periode_lalu2" class="text-end text-nowrap"></td>
                            </tr>
                            <tr>
                                <td class="text-center">5</td>
                                <td>TOTAL STOK</td>
                                <td id="qty" class="text-end text-nowrap"></td>
                            </tr>
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">TOTAL</th>
                                <th id="total_keluar" class="text-end">0</th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot> --}}
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>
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
        // Filter table
        const menu_id = '{{ $menu_id }}'
        const start = moment().subtract(29, 'days');
        const end = moment();

        $('#id_kategori_add').select2({
            width: '100%',
            placeholder: 'Pilih Kategori',
            allowClear: true
        });
        $('#id_barang_add').select2({
            width: '100%',
            placeholder: 'Pilih Barang',
            allowClear: true
        });

        $('#id_kategori_add').on('change', function() {
            showSelectLoading('#id_barang_add');
            let id_kategori = $(this).val();
            console.log(id_kategori);
            let url = "{{ url('/gudang/barang_masuk_detail/get_barang') }}" + "/" + id_kategori;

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
        $('#table_cut_off_div').hide();

        $('#btn_filter').click(function(e) {
            const id_barang = $('#id_barang_add').val() || '';
            const start_date = $('#start_date').val() || '';
            const end_date = $('#end_date').val() || '';

            if (!id_barang) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Nama barang wajib diisi.'
                });
                return;
            }

            $('#table_cut_off_div').show();
            $('#content_null').empty();
            table1.ajax.reload(null, true);
            table2.ajax.reload(null, true);
            $.ajax({
                url: "{{ url('/laporan/transaksi_lalu/') }}" + '/' +
                    "{{ $menu_id }}",
                data: {
                    start_date: start_date,
                    end_date: end_date,
                    id_barang: id_barang
                },
                method: 'GET',
                cache: false,
                success: function(response) {
                    $('#masuk_periode_lalu').html(response.data.masuk_periode_lalu);
                    $('#keluar_periode_lalu').html(response.data.keluar_periode_lalu);
                    $('#selisih_periode_lalu').html(response.data.selisih_periode_lalu);


                    $('#masuk_periode_sekarang').html(response.data.masuk_periode_sekarang);
                    $('#keluar_periode_sekarang').html(response.data
                        .keluar_periode_sekarang);
                    $('#selisih_periode_sekarang').html(response.data
                        .selisih_periode_sekarang);
                    $('#selisih_periode_lalu2').html(response.data.selisih_periode_lalu);
                    $('#qty').html(response.data.qty);
                    $('#button_excel').html(`
                        <a href="{{ url('/laporan/cut_off_excel') }}/${start_date}/${end_date}/${id_barang}/${menu_id}"
                        class="btn btn-success m-1">
                            <i class="bi bi-file-earmark-excel-fill"></i> Excel
                        </a>
                    `);

                },
                error: function(data) {
                    // Memastikan indikator loading tambahan juga tertutup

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

        const table1 = $('#tabel_keluar').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            paging: false,
            deferLoading: 0,

            ajax: {
                url: "{{ url('/laporan/barang_keluar_detail_dt/') }}" + '/' + "{{ $menu_id }}",
                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.id_barang = $('#id_barang_add').val() || '';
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
                    data: "nama_barang",
                    name: "nama_barang"
                },
                {
                    data: "kode_barang",
                    name: "kode_barang"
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
                    data: "keterangan",
                    name: "keterangan"
                },
                {
                    data: "nama_karyawan",
                    name: "nama_karyawan"
                },
                {
                    data: "satuan",
                    name: "satuan"
                },
                {
                    data: "jumlah",
                    name: "jumlah",
                    className: "text-end"
                },
            ],
            order: [
                [1, 'asc']
            ],
            drawCallback: function(settings) {
                let response = settings.json;

                if (response && response.total_keluar !== undefined) {
                    $('#total_keluar')
                        .html(response.total_keluar)
                        .addClass('text-end');
                }
            }
        });

        const table2 = $('#tabel_masuk').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            paging: false,

            ajax: {
                url: "{{ url('/laporan/barang_masuk_detail_dt/') }}" + '/' + "{{ $menu_id }}",
                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.id_barang = $('#id_barang_add').val() || '';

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
                    data: "nama_barang",
                    name: "nama_barang"
                },
                {
                    data: "kode_barang",
                    name: "kode_barang"
                },
                {
                    data: "no_bapb",
                    name: "no_bapb"
                },
                {
                    data: "tanggal_masuk",
                    name: "tanggal_masuk"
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
                    data: "satuan",
                    name: "satuan"
                },
                {
                    data: "jumlah",
                    name: "jumlah",
                    className: "text-end"
                },
            ],
            order: [
                [1, 'asc']
            ],
            drawCallback: function(settings) {
                let response = settings.json;

                if (response && response.total_masuk !== undefined) {
                    $('#total_masuk')
                        .html(response.total_masuk)
                        .addClass('text-end');
                }
            }
        });

    });
</script>
{{-- End Modal --}}

@include('template_bawah')
