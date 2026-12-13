<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/logo2.png" type="image/gif" sizes="16x16">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Pergudangan Wika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Jquery -->
    <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <!-- Jquery DataTables -->
    <script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- Bootstrap dataTables Javascript -->
    <script type="text/javascript" language="javascript"
        src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

</head>

<body style='font-family:tahoma; font-size:8pt;' onload="javascript:window.print()">

    <div class="border border-2 border-secondary">
        <table class="table table-stripped border border-2">
            <tbody>
                <tr class="bg-primary asoy text-white" width='20%'>
                    <td class="">
                        <ul class="list-unstyled text-center border border-2 border-secondary mb-5">
                            <li class="fw-bolder text-dark">PT. WIJAYA KARYA</li>
                            {{-- <li class="text-dark"><small>BANGUNAN GEDUNG</small></li> --}}
                            <li class="text-dark"><small>PROYEK</small></li>
                            <li class="text-dark"><small>{{ $proyek->nama_proyek }}</small></li>
                        </ul>
                    </td>

                    <td class="px-3 pt-4" width='50%'>
                        <ul class="list-unstyled text-center ">
                            <li class="fw-bolder text-dark"><small>BERITA ACARA PENERIMAAN BARANG</small></li>
                            <li class="fw-bold text-dark bg-danger border border-2 border-secondary">
                                <small>{{ $bapb->no_bapb }}</small>
                            </li>
                            <li class="mt-2">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <td class="border border-2 border-secondary px-1" width='20%'>
                                                <small>Levanisir</small>
                                            </td>
                                            <td class="border border-2 border-secondary px-1">
                                                <small><small>{{ $bapb->nama_supplier }}</small></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border border-2 border-secondary px-1" width='20%'>
                                                <small>Surat Jalan</small>
                                            </td>
                                            <td class="border border-2 border-secondary px-1">
                                                <small>
                                                    @foreach ($bapb->BarangMasukDetail as $i => $item)
                                                        {{ $item->surat_jalan }};&nbsp;
                                                    @endforeach
                                                </small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border border-2 border-secondary px-1" width='20%'>
                                                <small>Tanggal</small>
                                            </td>
                                            <td class="border border-2 border-secondary px-1">
                                                <small>{{ \Carbon\Carbon::parse($bapb->tanggal_masuk)->format('d-m-Y') }}</small>
                                            </td>
                                        </tr>
                                    </thead>
                                </table>
                            </li>
                        </ul>
                    </td>

                    <td class="" width='30%'>
                        <ul class="list-unstyled mb-0">
                            <li class="text-center px-5">
                                <table class="table border border-2 border-secondary mt-0">
                                    <tbody>
                                        <tr>
                                            <td class="px-1" width='30%'>
                                                <small>1. Supplier</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-1" width='30%'>
                                                <small>2. KSPP</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-1" width='30%'>
                                                <small>3. Gudang</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-1" width='30%'>
                                                <small>4. QC</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-1" width='30%'>
                                                <small>5. KSKA</small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </li>

                            <li class="">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <td class="px-1 border border-2 border-secondary" width='10%'>
                                                <small>S.P.B</small>
                                            </td>
                                            <td class="px-1 border border-2 border-secondary">
                                                <small></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-1 border border-2 border-secondary" width='10%'>
                                                <small>S.P.K</small>
                                            </td>
                                            <td class="px-1 border border-2 border-secondary">
                                                <small></small>
                                            </td>
                                        </tr>
                                    </thead>
                                </table>
                            </li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table">
            <tbody class="show_jenis_barang">
                <tr class="border border-2 border-success">
                    <td class="border border-2 border-secondary fw-bold text-center" width="1%"><small>No.</small>
                    </td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="8%"><small>KODE S.
                            DAYA</small></td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="20%"><small>JENIS
                            MATERIAL</small></td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="5%"><small>SAT</small>
                    </td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="8%"><small>VOL</small>
                    </td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="12%"><small>H.
                            SATUAN</small></td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="17%">
                        <small>JUMLAH</small>
                    </td>
                    <td class="border border-2 border-secondary fw-bold text-center" width="18%">
                        <small>KETERANGAN</small>
                    </td>
                </tr>

                <tr>
                    {{-- @foreach (range(1, 8) as $angka)
                        <td class="border border-2 border-secondary fw-bold text-center">
                            <small>{{ $angka }}</small>
                        </td>
                    @endforeach --}}
                </tr>

                @foreach ($bapb->BarangMasukDetail as $i => $item)
                    <tr>
                        <td class="border border-2 border-secondary text-center">
                            <small>{{ $i + 1 }}.</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>{{ $item->kode_sumber_daya ?? '' }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>{{ $item->nama_barang ?? '' }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>{{ $item->satuan ?? '' }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>{{ rtrim(rtrim(number_format($item->jumlah ?? 0, 3, ',', '.'), '0'), ',') }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>Rp.&nbsp;{{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>Rp.&nbsp;{{ number_format($item->harga ?? 0, 0, ',', '.') }}</small>
                        </td>

                        <td class="border border-2 border-secondary text-center">
                            <small>{{ $item->keterangan ?? '-' }}</small>
                        </td>
                    </tr>
                @endforeach

                <tr>
                    {{-- @for ($i = 0; $i < 8; $i++)
                        <td class="border border-2 border-secondary text-center">
                            @if ($i == 0)
                                .
                            @endif
                        </td>
                    @endfor --}}
                </tr>

                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="fw-bold text-center">
                        <small>
                            <p>JUMLAH</p>
                        </small>
                    </td>
                    <td class="border border-2 border-secondary text-center">
                        <small>
                            Rp.&nbsp;{{ number_format($total_harga ?? 0, 0, ',', '.') }}
                        </small>
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <table class="table">
            <tbody class="show_jenis_barang">
                <tr class="">
                    <td class="" width='8%'><small>Catatan :</small></td>
                    <td class="" width='7%'><small>1,3,4,5</small></td>
                    <td class="" width='1%'><small>:</small></td>
                    <td class=""><small>Diisi oleh Bag. Gudang</small></td>
                </tr>
                <tr class="">
                    <td class="" width='8%'></td>
                    <td class="" width='7%'><small>6,7</small></td>
                    <td class="" width='1%'><small>:</small></td>
                    <td class=""><small>Diisi oleh Bag. KSPP</small></td>
                </tr>
                <tr class="">
                    <td class="" width='8%'></td>
                    <td class="" width='7%'><small>2,8</small></td>
                    <td class="" width='1%'><small>:</small></td>
                    <td class=""><small>Komersial</small></td>
                </tr>
            </tbody>
        </table>

        <ul class=""></ul>

        <table class="table">
            <tbody class="show_jenis_barang">
                <tr>
                    <td class="text-center" width="20%">
                        <small>
                            <p>KSPP</p>
                        </small>
                    </td>
                    <td class="text-center" width="20%">
                        <small>
                            <p>KSKA</p>
                        </small>
                    </td>

                    <td class="text-center" width="20%">
                        <small>
                            <p>KEUANGAN</p>
                        </small>
                    </td>
                    <td class="text-center" width="20%">
                        <small>
                            <p>GUDANG</p>
                        </small>
                    </td>
                    <td class="text-center" width="20%">
                        <small>
                            <p>QC</p>
                        </small>
                    </td>

                </tr>

                <tr>
                    <td class="pt-1 text-center">
                        @if (!empty($bapb->ttd_atasan2))
                            <img src="{{ asset('storage/signatures/' . basename($bapb->ttd_atasan2)) }}"
                                style="max-width: 120px; max-height: 50px; object-fit: contain; display: block; margin: 0 auto -5px;">
                        @else
                            <div style="height: 45px;"></div>
                        @endif

                        <small>({{ $bapb->nama_atasan2 ?? '...................................' }})</small>
                    </td>

                    <td class="pt-1 text-center">
                        @if (!empty($bapb->ttd_atasan3))
                            <img src="{{ asset('storage/signatures/' . basename($bapb->ttd_atasan3)) }}"
                                style="max-width: 120px; max-height: 50px; object-fit: contain; display: block; margin: 0 auto -5px;">
                        @else
                            <div style="height: 45px;"></div>
                        @endif

                        <small>({{ $bapb->nama_atasan3 ?? '...................................' }})</small>
                    </td>

                    <td class="pt-1 text-center">
                        @if (!empty($bapb->ttd_atasan4))
                            <img src="{{ asset('storage/signatures/' . basename($bapb->ttd_atasan4)) }}"
                                style="max-width: 120px; max-height: 50px; object-fit: contain; display: block; margin: 0 auto -5px;">
                        @else
                            <div style="height: 45px;"></div>
                        @endif

                        <small>({{ $bapb->nama_atasan4 ?? '...................................' }})</small>
                    </td>

                    <td class="pt-1 text-center">
                        @if (!empty($bapb->ttd_karyawan))
                            <img src="{{ asset('storage/signatures/' . basename($bapb->ttd_karyawan)) }}"
                                style="max-width: 120px; max-height: 50px; object-fit: contain; display: block; margin: 0 auto -5px;">
                        @else
                            <div style="height: 45px;"></div>
                        @endif

                        <small>({{ $bapb->nama_karyawan ?? '...................................' }})</small>
                    </td>

                    <td class="pt-5 text-center">
                        <small>(...................................)</small>
                    </td>
                </tr>

                <tr>
                    <td class="py-1">
                        <small>*Harap dilampirkan pada saat Penagihan</small>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <style media="print">
        .asoy {
            padding: 0 !important;
            margin: 0 !important;
        }

        ul li {
            padding: 0 !important;
            margin: 0 !important;
        }

        tr td {
            padding: 0 !important;
            margin: 0 !important;
            font-size: 9pt;
            font-family: 'Times New Roman', Times, serif;
        }

        table {
            margin: 0;
            color: #000;
            background-color: #fff;
        }
    </style>

</body>

</html>
