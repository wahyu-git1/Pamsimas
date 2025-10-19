<?php

namespace App\Exports;

use App\Models\Pemakaian;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Carbon\Carbon;

class LaporanExport implements WithMultipleSheets
{
    protected $jenisLaporan;
    protected $startDate;
    protected $endDate;
    protected $judul;

    public function __construct($jenisLaporan, $startDate, $endDate, $judul)
    {
        $this->jenisLaporan = $jenisLaporan;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->judul = $judul;
    }

    public function sheets(): array
    {
        $sheets = [];

        switch ($this->jenisLaporan) {
            case 'pemakaian':
                $sheets[] = new PemakaianSheet($this->startDate, $this->endDate, $this->judul);
                break;
            case 'pembayaran':
                $sheets[] = new PembayaranSheet($this->startDate, $this->endDate, $this->judul);
                break;
            case 'pelanggan':
                $sheets[] = new PelangganSheet($this->startDate, $this->endDate, $this->judul);
                break;
            case 'keuangan':
                $sheets[] = new KeuanganSheet($this->startDate, $this->endDate, $this->judul);
                break;
        }

        return $sheets;
    }
}

// Sheet untuk Laporan Pemakaian
class PemakaianSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $judul;

    public function __construct($startDate, $endDate, $judul)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->judul = $judul;
    }

    public function collection()
    {
        return Pemakaian::with(['customer', 'pegawai.user'])
            ->whereBetween('periode_bulan', [$this->startDate, $this->endDate])
            ->where('status', 'confirmed')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Periode',
            'Nomer Pelanggan',
            'Nama Pelanggan',
            'Meteran Bulan Lalu (m³)',
            'Meteran Bulan Ini (m³)',
            'Pemakaian (m³)',
            'Input Oleh',
            'Tanggal Input'
        ];
    }

    public function map($pemakaian): array
    {
        return [
            $pemakaian->periode_bulan->format('F Y'),
            $pemakaian->customer->nomer_pelanggan,
            $pemakaian->customer->nama_lengkap,
            $pemakaian->meteran_bulan_lalu,
            $pemakaian->meteran_bulan_ini,
            $pemakaian->pemakaian_meter,
            $pemakaian->pegawai->user->name,
            $pemakaian->created_at->format('d/m/Y H:i')
        ];
    }

    public function title(): string
    {
        return 'Laporan Pemakaian';
    }
}

// Sheet untuk Laporan Pembayaran
class PembayaranSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $judul;

    public function __construct($startDate, $endDate, $judul)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->judul = $judul;
    }

    public function collection()
    {
        return Pembayaran::with(['customer', 'tagihan', 'verifier'])
            ->whereBetween('tanggal_bayar', [$this->startDate, $this->endDate])
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode Pembayaran',
            'Nomer Pelanggan',
            'Nama Pelanggan',
            'Periode Tagihan',
            'Metode Pembayaran',
            'Jumlah Bayar (Rp)',
            'Tanggal Bayar',
            'Status Verifikasi',
            'Diverifikasi Oleh',
            'Tanggal Verifikasi'
        ];
    }

    public function map($pembayaran): array
    {
        return [
            $pembayaran->kode_pembayaran,
            $pembayaran->customer->nomer_pelanggan,
            $pembayaran->customer->nama_lengkap,
            $pembayaran->tagihan->periode_tagihan->format('F Y'),
            $pembayaran->metode_pembayaran_text,
            $pembayaran->jumlah_bayar,
            $pembayaran->tanggal_bayar->format('d/m/Y'),
            $pembayaran->status_verifikasi_text,
            $pembayaran->verifier ? $pembayaran->verifier->name : '-',
            $pembayaran->verified_at ? $pembayaran->verified_at->format('d/m/Y H:i') : '-'
        ];
    }

    public function title(): string
    {
        return 'Laporan Pembayaran';
    }
}

// Sheet untuk Laporan Pelanggan
class PelangganSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $judul;

    public function __construct($startDate, $endDate, $judul)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->judul = $judul;
    }

    public function collection()
    {
        return Customer::with(['user'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nomer Pelanggan',
            'Nama Lengkap',
            'Alamat',
            'No. Telepon',
            'RT/RW',
            'Kelurahan',
            'Kecamatan',
            'Status',
            'Tanggal Daftar'
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->nomer_pelanggan,
            $customer->nama_lengkap,
            $customer->alamat,
            $customer->no_telp ?? '-',
            $customer->rt_rw ?? '-',
            $customer->kelurahan ?? '-',
            $customer->kecamatan ?? '-',
            $customer->status_aktif ? 'Aktif' : 'Non-Aktif',
            $customer->created_at->format('d/m/Y')
        ];
    }

    public function title(): string
    {
        return 'Laporan Pelanggan';
    }
}

// Sheet untuk Laporan Keuangan
class KeuanganSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $judul;

    public function __construct($startDate, $endDate, $judul)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->judul = $judul;
    }

    public function collection()
    {
        return Tagihan::with(['customer', 'pembayaran'])
            ->whereBetween('periode_tagihan', [$this->startDate, $this->endDate])
            ->get();
    }

    public function headings(): array
    {
        return [
            'Periode',
            'Nomer Pelanggan',
            'Nama Pelanggan',
            'Pemakaian (m³)',
            'Total Tagihan (Rp)',
            'Status Pembayaran',
            'Batas Bayar',
            'Tanggal Bayar',
            'Kode Pembayaran'
        ];
    }

    public function map($tagihan): array
    {
        return [
            $tagihan->periode_tagihan->format('F Y'),
            $tagihan->customer->nomer_pelanggan,
            $tagihan->customer->nama_lengkap,
            $tagihan->pemakaian_meter,
            $tagihan->total_tagihan,
            $tagihan->status_pembayaran_text,
            $tagihan->batas_bayar->format('d/m/Y'),
            $tagihan->tanggal_bayar ? $tagihan->tanggal_bayar->format('d/m/Y') : '-',
            $tagihan->pembayaran ? $tagihan->pembayaran->kode_pembayaran : '-'
        ];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }
}