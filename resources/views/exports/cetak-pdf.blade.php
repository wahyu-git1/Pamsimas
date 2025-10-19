{{-- resources/views/tagihan/cetak-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Tagihan PAMSIMAS</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10px;
            background-color: #fff;
        }
        .page-break {
            page-break-after: always;
        }
        .tagihan-container {
            width: 100%;
            height: 80mm; /* 1/3 dari A4 */
            border-bottom: 1px dashed #ccc;
            padding: 5mm;
            box-sizing: border-box;
            position: relative;
        }
        .tagihan-container:last-child {
            border-bottom: none;
        }
        .header {
            text-align: center;
            margin-bottom: 8px;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header h2 {
            font-size: 12px;
            margin: 2px 0;
            font-weight: normal;
        }
        .content {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .left, .right {
            width: 70%;
        }
        .info-row {
            display: flex !important;
            align-items: center !important;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .info-label {
            font-weight: bold;
            margin-right: 4px;
            white-space: nowrap;
        }

        .info-value {
            flex: 1;
            word-wrap: break-word;
        }
        .footer {
            position: absolute;
            bottom: 20mm;
            width: calc(100% - 10mm);
            display: flex;
            justify-content: space-between;
            font-size: 8px;
            border-top: 1px solid #ddd;
            padding-top: 3px;
        }
        .status-lunas {
            color: green;
            font-weight: bold;
        }
        .status-belum-bayar {
            color: red;
            font-weight: bold;
        }
        .status-telat {
            color: orange;
            font-weight: bold;
        }
        .table-detail {
            width: 80%;
            border-collapse: collapse;
            margin: 8px 0;
            font-size: 9px;
        }
        .table-detail td {
            padding: 3px;
            border: 1px solid #ddd;
        }
        .table-detail .label {
            font-weight: bold;
            background-color: #f5f5f5;
            width: 35%;
        }
        .total-section {
            text-align: right;
            margin-top: 5px;
            margin-right: 5%;
            font-weight: bold;
            font-size: 11px;
        }
        .nomor-tagihan {
            position: absolute;
            top: 5mm;
            right: 30mm;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    @foreach($tagihan as $index => $item)
        <div class="tagihan-container">
            <!-- Nomor Tagihan -->
            <div class="nomor-tagihan">
                No: {{ $item->nomor_tagihan ?? 'TGH-' . $item->id }}
            </div>

            <!-- Header -->
            <div class="header">
                <h1>SAMBENG TIRTO LANCAR</h1>
                <h2>LAPORAN TAGIHAN KEPADA KONSUMEN</h2>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Bagian Kiri -->
                <div class="left">
                    <div class="info-row">
                        <span class="info-label">Nama           :</span>
                        <span class="info-value">{{ $item->customer->nama_lengkap }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">No. Pelanggan  :</span>
                        <span class="info-value">{{ $item->customer->nomer_pelanggan  }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Alamat         :</span>
                        <span class="info-value">{{$item->customer->alamat }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">RT/RW          :</span>
                        <span class="info-value">{{ $item->customer->rt_rw ?? '-' }}</span>
                    </div>


                    <div class="info-row">
                        <span class="info-label">Telepon        :</span>
                        <span class="info-value">{{ $item->customer->no_telp}}</span>
                    </div>

                </div>

                <!-- Bagian Kanan -->
                <div class="right">
                    <div class="info-row">
                        <div class="info-label">Periode</div>
                        <div class="info-value">: {{ \Carbon\Carbon::parse($item->periode_tagihan)->translatedFormat('F Y') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Status</div>
                        <div class="info-value">: 
                            <span class="status-{{ $item->status_pembayaran }}">
                                @if($item->status_pembayaran === 'lunas')
                                    LUNAS
                                @elseif($item->status_pembayaran === 'telat')
                                    TELAT BAYAR
                                @else
                                    BELUM BAYAR
                                @endif
                            </span>
                        </div>
                    </div>
                    @if($item->pemakaian)
                    <div class="info-row">
                        <div class="info-label">Meter Lalu</div>
                        <div class="info-value">: {{ number_format($item->pemakaian->meteran_bulan_lalu, 0) }} m³</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Meter Sekarang</div>
                        <div class="info-value">: {{ number_format($item->pemakaian->meteran_bulan_ini, 0) }} m³</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tabel Detail Tagihan -->
            <table class="table-detail">
                <tr>
                    <td class="label">Pemakaian Meter</td>
                    <td>{{ number_format($item->pemakaian_meter, 0) }} m³</td>
                    <td class="label">Harga per Meter</td>
                    <td>Rp {{ number_format($item->harga_per_meter, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Subtotal Pemakaian</td>
                    <td>Rp {{ number_format($item->pemakaian_meter * $item->harga_per_meter, 0, ',', '.') }}</td>
                    <td class="label">Beban Tetap</td>
                    <td>Rp {{ number_format($item->beban_tetap, 0, ',', '.') }}</td>
                </tr>
            </table>

            <!-- Total Tagihan -->
            <div class="total-section">
                TOTAL TAGIHAN: Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
            </div>

            <!-- Footer -->
            <div class="footer">
                <div>
                    <div style="text-align: right; margin-right: 5%;" ><strong>Tanggal Pencatatan:</strong> 
                        {{ $item->pemakaian && $item->pemakaian->created_at ? 
                           \Carbon\Carbon::parse($item->pemakaian->created_at)->format('d/m/Y') : '-' }}
                    </div>
                    <div style="text-align: right; margin-right: 5%;" ><strong>Pegawai:</strong> 
                        {{ $item->pemakaian && $item->pemakaian->pegawai && $item->pemakaian->pegawai->user ? 
                           $item->pemakaian->pegawai->user->name : '-' }}
                    </div>
                </div>
                <div style="text-align: right; margin-right: 5%;">
                    <div><strong>Tanggal Cetak:</strong> {{ $tanggal_cetak }}</div>
                    <div><strong>Dicetak oleh:</strong> {{ $user->name }}</div>
                </div>
            </div>
        </div>

        <!-- Page break setiap 3 item (kecuali item terakhir) -->
        @if(($index + 1) % 3 == 0 && !$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>