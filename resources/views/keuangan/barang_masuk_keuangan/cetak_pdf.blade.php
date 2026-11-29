<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="img/logo2.png" type="image/png">

    <title>Pergudangan Wika - BAPB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Tahoma, sans-serif;
            font-size: 8pt;
            color: #000;
        }

        .bapb-container {
            border: 2px solid #6c757d;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #000;
        }

        .table {
            margin-bottom: 0;
        }

        .table td {
            vertical-align: middle;
        }

        .border-custom {
            border: 1px solid #000 !important;
        }

        .header-title {
            font-weight: bold;
            text-align: center;
        }

        .header-box {
            border: 1px solid #000;
            text-align: center;
            padding: 3px;
        }

        .header-info td {
            padding: 2px 4px;
        }

        .material-table th,
        .material-table td {
            border: 1px solid #000;
            padding: 3px;
            font-size: 8pt;
        }

        .material-table th {
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .signature-table td {
            text-align: center;
            border: none;
            padding: 3px;
        }

        .signature-space {
            height: 65px;
        }

        .notes-table td {
            padding: 2px 4px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }

            body {
                font-family: "Times New Roman", Times, serif;
                font-size: 9pt;
                margin: 0;
                padding: 0;
            }

            .bapb-container {
                border: 1px solid #000;
            }

            table {
                margin: 0 !important;
            }

            tr,
            td,
            th {
                page-break-inside: avoid;
            }

            .no-print {
                display: none !important;
            }

            .material-table th,
            .material-table td {
                font-size: 9pt;
                padding: 3px;
            }

            .header-info td {
                padding: 2px 4px;
            }

            .signature-space {
                height: 65px;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container-fluid">
        <div class="bapb-container">

            <!-- HEADER -->
            <table class="table">
                <tbody>
                    <tr>

                        <!-- KOP PROYEK -->
                        <td width="20%" class="align-top">
                            <div class="header-box mb-3">
                                <div class="fw-bold">
                                    PT. WIJAYA KARYA
                                </div>

                                <div>
                                    <small>BANGUNAN GEDUNG</small>
                                </div>

                                <div>
                                    <small>PROYEK</small>
                                </div>

                                <div>
                                    <small>KEDIRI</small>
                                </div>
                            </div>
                        </td>

                        <!-- INFORMASI BAPB -->
                        <td width="50%" class="align-top px-3">

                            <div class="header-title mb-1">
                                BERITA ACARA PENERIMAAN BARANG
                            </div>

                            <div class="header-box fw-bold mb-2">
                                BAPB/001/WIKA/2026
                            </div>

                            <table class="header-info">
                                <tbody>

                                    <tr>
                                        <td width="20%" class="border-custom">
                                            <small>Levanisir</small>
                                        </td>

                                        <td class="border-custom">
                                            <small>
                                                PT. SUPPLIER CONTOH
                                            </small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>Surat Jalan</small>
                                        </td>

                                        <td class="border-custom">
                                            <small>
                                                SJ-001/2026; SJ-002/2026
                                            </small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>Tanggal</small>
                                        </td>

                                        <td class="border-custom">
                                            <small>27-11-2026</small>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>

                        </td>

                        <!-- DISTRIBUSI DOKUMEN -->
                        <td width="30%" class="align-top">

                            <table class="table border-custom mb-2">
                                <tbody>

                                    <tr>
                                        <td class="border-custom">
                                            <small>1. Supplier</small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>2. KSPP</small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>3. Gudang</small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>4. QC</small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>5. KSKA</small>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>

                            <table class="table">
                                <tbody>

                                    <tr>
                                        <td width="20%" class="border-custom">
                                            <small>S.P.B</small>
                                        </td>

                                        <td class="border-custom">
                                            <small>&nbsp;</small>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="border-custom">
                                            <small>S.P.K</small>
                                        </td>

                                        <td class="border-custom">
                                            <small>&nbsp;</small>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>

                        </td>

                    </tr>
                </tbody>
            </table>

            <!-- TABEL MATERIAL -->
            <table class="table material-table">

                <thead>
                    <tr>
                        <th width="3%">No.</th>
                        <th width="10%">KODE S. DAYA</th>
                        <th width="24%">JENIS MATERIAL</th>
                        <th width="5%">SAT</th>
                        <th width="10%">VOL</th>
                        <th width="12%">H. SATUAN</th>
                        <th width="17%">JUMLAH</th>
                        <th width="19%">KETERANGAN</th>
                    </tr>

                    <tr>
                        <th>1</th>
                        <th>2</th>
                        <th>3</th>
                        <th>4</th>
                        <th>5</th>
                        <th>6</th>
                        <th>7</th>
                        <th>8</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- BARANG 1 -->
                    <tr>
                        <td class="text-center">1.</td>
                        <td class="text-center">MAT-001</td>
                        <td>Semen Portland</td>
                        <td class="text-center">Zak</td>
                        <td class="text-center">100,000</td>
                        <td class="text-right">75.000</td>
                        <td class="text-right">7.500.000</td>
                        <td>Baik</td>
                    </tr>

                    <!-- BARANG 2 -->
                    <tr>
                        <td class="text-center">2.</td>
                        <td class="text-center">MAT-002</td>
                        <td>Besi Beton 10 mm</td>
                        <td class="text-center">Batang</td>
                        <td class="text-center">50,000</td>
                        <td class="text-right">85.000</td>
                        <td class="text-right">4.250.000</td>
                        <td>Baik</td>
                    </tr>

                    <!-- BARANG 3 -->
                    <tr>
                        <td class="text-center">3.</td>
                        <td class="text-center">MAT-003</td>
                        <td>Pasir Beton</td>
                        <td class="text-center">M3</td>
                        <td class="text-center">10,000</td>
                        <td class="text-right">250.000</td>
                        <td class="text-right">2.500.000</td>
                        <td>Baik</td>
                    </tr>

                    <!-- BARIS KOSONG -->
                    <tr>
                        <td class="text-center">&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <!-- TOTAL -->
                    <tr>
                        <td colspan="5"></td>

                        <td class="text-center fw-bold">
                            JUMLAH
                        </td>

                        <td class="text-right fw-bold">
                            14.250.000
                        </td>

                        <td></td>
                    </tr>

                </tbody>
            </table>

            <!-- CATATAN -->
            <table class="table notes-table mt-2">
                <tbody>

                    <tr>
                        <td width="8%">
                            <small>Catatan :</small>
                        </td>

                        <td width="7%">
                            <small>1,3,4,5</small>
                        </td>

                        <td width="1%">
                            <small>:</small>
                        </td>

                        <td>
                            <small>Diisi oleh Bag. Gudang</small>
                        </td>
                    </tr>

                    <tr>
                        <td></td>

                        <td>
                            <small>6,7</small>
                        </td>

                        <td>
                            <small>:</small>
                        </td>

                        <td>
                            <small>Diisi oleh Bag. KSPP</small>
                        </td>
                    </tr>

                    <tr>
                        <td></td>

                        <td>
                            <small>2,8</small>
                        </td>

                        <td>
                            <small>:</small>
                        </td>

                        <td>
                            <small>Pengadaan</small>
                        </td>
                    </tr>

                </tbody>
            </table>

            <!-- TANDA TANGAN -->
            <table class="table signature-table mt-3">
                <tbody>

                    <tr>
                        <td width="25%">
                            <small>KSPP</small>
                        </td>

                        <td width="25%">
                            <small>KSKA</small>
                        </td>

                        <td width="25%">
                            <small>QC</small>
                        </td>

                        <td width="25%">
                            <small>GUDANG</small>
                        </td>
                    </tr>

                    <tr>
                        <td class="signature-space"></td>
                        <td class="signature-space"></td>
                        <td class="signature-space"></td>
                        <td class="signature-space"></td>
                    </tr>

                    <tr>
                        <td>
                            <small>(...................................)</small>
                        </td>

                        <td>
                            <small>(...................................)</small>
                        </td>

                        <td>
                            <small>(...................................)</small>
                        </td>

                        <td>
                            <small>(...................................)</small>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" class="text-start pt-3">
                            <small>
                                *Harap dilampirkan pada saat Penagihan
                            </small>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
