@include('template_atas')
@include('template_css')
@include('sweetalert::alert')
<style>
    #tabel_mutasi2 {
        display: none !important;
    }

    .dt-buttons .dt-button.btn-success,
    .dt-buttons .dt-button.btn-primary {
        border: 0;
        border-radius: 0.375rem;
        color: #fff;
        font-weight: 600;
        padding: 0.45rem 0.85rem;
        transition: filter 0.15s ease, transform 0.15s ease;
    }

    .dt-buttons .dt-button.btn-success {
        background-color: #198754;
    }

    .dt-buttons .dt-button.btn-primary {
        background-color: #0d6efd;
    }

    .dt-buttons .dt-button:hover {
        filter: brightness(0.92);
        transform: translateY(-1px);
    }
</style>
<main class="flex-grow-1 p-4">
    <h3 class="h3 mb-0">Master Barang</h3>
    <div class="my-3">
        <div class="shadow mb-2 p-3 table-responsive bg-white">
            <table id="tabel_mutasi2" class="table" style="font-size: small;">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>KODE BARANG</th>
                        <th>NAMA BARANG</th>
                        <th>MASUK</th>
                        <th>KELUAR</th>
                        <th>SISA SALDO</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <table id="tabel_mutasi" class="table" style="font-size: small;">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>KODE BARANG</th>
                        <th>NAMA BARANG</th>
                        <th>MASUK</th>
                        <th>KELUAR</th>
                        <th>SISA SALDO</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.4/css/buttons.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.4/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.4/js/buttons.print.min.js"></script>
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

        const table = $('#tabel_mutasi').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            ajax: {
                url: "{{ url('/laporan/mutasi_dt') }}",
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
                    data: "kode_barang",
                    name: "kode_barang"
                },
                {
                    data: "nama_barang",
                    name: "nama_barang"
                },
                {
                    data: "total_masuk",
                    name: "total_masuk"
                },
                {
                    data: "total_keluar",
                    name: "total_keluar"
                },
                {
                    data: "total_selisih",
                    name: "total_selisih"
                },
            ],
            order: [
                [1, 'asc']
            ],
        });
        const table2 = $('#tabel_mutasi2').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            paging: false,
            searching: false,
            info: false,
            layout: {
                topStart: {
                    buttons: [{
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: 'Mutasi Barang',
                        className: 'btn btn-success btn-sm'
                    }, {
                        extend: 'print',
                        text: 'Print',
                        title: 'Mutasi Barang',
                        className: 'btn btn-primary btn-sm'
                    }]
                }
            },
            ajax: {
                url: "{{ url('/laporan/mutasi_dt') }}",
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
                    data: "kode_barang",
                    name: "kode_barang"
                },
                {
                    data: "nama_barang",
                    name: "nama_barang"
                },
                {
                    data: "total_masuk",
                    name: "total_masuk"
                },
                {
                    data: "total_keluar",
                    name: "total_keluar"
                },
                {
                    data: "total_selisih",
                    name: "total_selisih"
                },
            ],
            order: [
                [1, 'asc']
            ],
        });
    });
</script>
{{-- End Modal --}}

@include('template_bawah')
