<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pergudangan Wika</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .container {
            width: 100%;
            margin: auto;
        }

        table {
            width: 100%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #3c3c3c;
            padding: 3px 8px;
        }

        th {
            text-align: center;
        }

        .bg-primary {
            background-color: #0d6efd;
            color: white;
        }

        .table-warning {
            background-color: #fff3cd;
        }

        .table-danger {
            background-color: #f8d7da;
        }

        .table-primary {
            background-color: #cfe2ff;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .laporan-title {
            font-size: 14px;
            margin-top: 25px;
        }
    </style>
</head>

<body>
    <input type="hidden" id="start_date" value="{{ $start_date }}">
    <input type="hidden" id="end_date" value="{{ $end_date }}">
    <input type="hidden" id="id_barang_add" value="{{ $barang->id }}">
    <input type="hidden" id="menu_id" value="{{ $menu_id }}">
    <div class="container">

        <!-- INFORMASI BARANG -->
        <table>
            <thead>
                <tr class="bg-primary">
                    <th>DARI TANGGAL</th>
                    <th>SAMPAI TANGGAL</th>
                    <th>NAMA BARANG</th>
                    <th>KODE BARANG</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>{{ $start }}</td>
                    <td>{{ $end }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kode_barang }}</td>
                </tr>
            </tbody>
        </table>

        <!-- LAPORAN MASUK -->
        <p class="laporan-title">LAPORAN MASUK</p>

        <table id="tabel_masuk" class="table" style="font-size: small;">
            <thead>
                <tr class="bg-primary">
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

        <!-- LAPORAN KELUAR -->
        <p class="laporan-title">LAPORAN KELUAR</p>

        <table id="tabel_keluar" class="table" style="font-size: small;">
            <thead>
                <tr class="bg-primary">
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

        <!-- NERACA BULANAN -->
        <p class="laporan-title">TRANSAKSI PERIODE LALU</p>

        <table id="tabel_selisih_lalu" class="table">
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
        </table>

        <p class="laporan-title">TRANSAKSI PERIODE SEKARANG</p>
        <table id="tabel_selisih_sekarang" class="table">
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
        </table>

    </div>

</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    function downloadExcel() {
        const exportDocument = document.documentElement.cloneNode(true);
        exportDocument.querySelectorAll('script, input').forEach(element => element.remove());

        const blob = new Blob(['\uFEFF', '<!DOCTYPE html>', exportDocument.outerHTML], {
            type: 'application/vnd.ms-excel;charset=utf-8'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'APG.xls';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    let completedDataSources = 0;

    function onDataSourceLoaded() {
        completedDataSources++;
        if (completedDataSources === 3) {
            downloadExcel();
        }
    }

    const id_barang = $('#id_barang_add').val() || '';
    const start_date = $('#start_date').val() || '';
    const end_date = $('#end_date').val() || '';
    const menu_id = $('#menu_id').val() || '';
    const table1 = $('#tabel_keluar').DataTable({
        processing: true,
        responsive: true,
        serverSide: true,
        paging: false,
        searching: false,
        info: false,
        ajax: {
            url: "{{ url('/laporan/barang_keluar_detail_dt/') }}" + '/' + menu_id,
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
        },

        initComplete: function() {
            onDataSourceLoaded();
        }
    });
    const table2 = $('#tabel_masuk').DataTable({
        processing: true,
        responsive: true,
        serverSide: true,
        paging: false,
        searching: false,
        info: false,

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
        },

        initComplete: function() {
            onDataSourceLoaded();
        }
    });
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

            onDataSourceLoaded();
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
</script>

</html>
