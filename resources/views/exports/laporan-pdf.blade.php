<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .header .subtitle { color: #666; margin: 5px 0; }
        .summary { margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px; }
        .summary h3 { margin-top: 0; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; color: #666; font-size: 12px; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $judul }}</h1>
        <div class="subtitle">Periode: {{ $periode }}</div>
        <div class="subtitle">Dibuat pada: {{ $generated_at }} oleh {{ $generated_by }}</div>
    </div>

    @if(!empty($summary))
    <div class="summary">
        <h3>Ringkasan</h3>
        <table style="width: 100%;">
            @foreach($summary as $key => $value)
            <tr>
                <td style="width: 40%; padding: 5px; font-weight: bold;">{{ $key }}</td>
                <td style="padding: 5px;">{{ $value }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    @if($jenis_laporan === 'pemakaian' && count($data) > 0)
    <h3>Detail Pemakaian</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Periode</th>
                <th>Pelanggan</th>
                <th>Meter Lalu</th>
                <th>Meter Ini</th>
                <th>Pemakaian (m³)</th>
                <th>Input Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->periode_bulan->format('M Y') }}</td>
                <td>{{ $item->customer->nama_lengkap }}<br><small>{{ $item->customer->nomer_pelanggan }}</small></td>
                <td>{{ number_format($item->meteran_bulan_lalu, 0) }}</td>
                <td>{{ number_format($item->meteran_bulan_ini, 0) }}</td>
                <td>{{ number_format($item->pemakaian_meter, 0) }}</td>
                <td>{{ $item->pegawai->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @elseif($jenis_laporan === 'pembayaran' && count($data) > 0)
    <h3>Detail Pembayaran</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Periode</th>
                <th>Metode</th>
                <th>Jumlah (Rp)</th>
                <th>Status</th>
                <th>Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->kode_pembayaran }}</td>
                <td>{{ $item->customer->nama_lengkap }}</td>
                <td>{{ $item->tagihan->periode_tagihan->format('M Y') }}</td>
                <td>{{ $item->metode_pembayaran_text }}</td>
                <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                <td>{{ $item->status_verifikasi_text }}</td>
                <td>{{ $item->tanggal_bayar->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @elseif($jenis_laporan === 'pelanggan' && count($data) > 0)
    <h3>Detail Pelanggan</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nomer</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->nomer_pelanggan }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ Str::limit($item->alamat, 50) }}</td>
                <td>{{ $item->no_telp ?? '-' }}</td>
                <td>{{ $item->status_aktif ? 'Aktif' : 'Non-Aktif' }}</td>
                <td>{{ $item->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @elseif($jenis_laporan === 'keuangan')
    <h3>Detail Tagihan</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Periode</th>
                <th>Pelanggan</th>
                <th>Pemakaian (m³)</th>
                <th>Tagihan (Rp)</th>
                <th>Status</th>
                <th>Batas Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['tagihan'] as $item)
            <tr>
                <td>{{ $item->periode_tagihan->format('M Y') }}</td>
                <td>{{ $item->customer->nama_lengkap }}</td>
                <td>{{ number_format($item->pemakaian_meter, 0) }}</td>
                <td>Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}</td>
                <td>{{ $item->status_pembayaran_text }}</td>
                <td>{{ $item->batas_bayar->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>Dibuat secara otomatis oleh Sistem PAMSIMAS</p>
    </div>
</body>
</html>