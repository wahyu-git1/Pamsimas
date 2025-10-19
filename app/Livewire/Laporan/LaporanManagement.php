<?php

namespace App\Livewire\Laporan;

use App\Models\Laporan;
use App\Models\Pemakaian;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanManagement extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $judul, $jenis_laporan, $periode_mulai, $periode_selesai;
    public $laporan_id;
    public $search = '';
    public $jenisFilter = '';
    public $isOpen = false;
    public $isGenerating = false;

    // Data untuk preview
    public $dataLaporan = [];
    public $summaryData = [];

    protected function rules()
    {
        return [
            'judul' => 'required|string|max:255',
            'jenis_laporan' => 'required|in:pemakaian,pembayaran,pelanggan,keuangan',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
        ];
    }

    public function mount()
    {
        // Set default periode: bulan ini
        $this->periode_mulai = now()->startOfMonth()->format('Y-m-d');
        $this->periode_selesai = now()->endOfMonth()->format('Y-m-d');
    }

    public function render()
    {
        $laporan = Laporan::with('generator')
            ->when($this->search, function ($query) {
                return $query->where('judul', 'like', '%' . $this->search . '%');
            })
            ->when($this->jenisFilter, function ($query) {
                return $query->where('jenis_laporan', $this->jenisFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.laporan.laporan-management', compact('laporan'))
            ->layout('layouts.app');
    }

    public function resetFilters()
    {
        $this->reset(['search', 'jenisFilter']);
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isOpen = true;
        $this->judul = 'Laporan ' . now()->format('d M Y');
    }

    public function preview()
    {
        $this->validate();

        $start = Carbon::parse($this->periode_mulai);
        $end = Carbon::parse($this->periode_selesai);

        $this->dataLaporan = [];
        $this->summaryData = [];

        switch ($this->jenis_laporan) {
            case 'pemakaian':
                $this->previewLaporanPemakaian($start, $end);
                break;
            case 'pembayaran':
                $this->previewLaporanPembayaran($start, $end);
                break;
            case 'pelanggan':
                $this->previewLaporanPelanggan($start, $end);
                break;
            case 'keuangan':
                $this->previewLaporanKeuangan($start, $end);
                break;
        }
    }

    private function previewLaporanPemakaian($start, $end)
    {
        $data = Pemakaian::with(['customer', 'pegawai.user'])
            ->whereBetween('periode_bulan', [$start, $end])
            ->where('status', 'confirmed')
            ->get();

        $this->dataLaporan = $data;
        
        $this->summaryData = [
            'Total Pelanggan' => $data->unique('customer_id')->count(),
            'Total Pemakaian (m³)' => number_format($data->sum('pemakaian_meter'), 0),
            'Rata-rata Pemakaian (m³)' => number_format($data->avg('pemakaian_meter'), 2),
            'Periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y')
        ];
    }

    private function previewLaporanPembayaran($start, $end)
    {
        $data = Pembayaran::with(['customer', 'tagihan', 'verifier'])
            ->whereBetween('tanggal_bayar', [$start, $end])
            ->get();

        $this->dataLaporan = $data;
        
        $verified = $data->where('status_verifikasi', 'verified');
        $pending = $data->where('status_verifikasi', 'pending');
        $rejected = $data->where('status_verifikasi', 'rejected');

        $this->summaryData = [
            'Total Pembayaran' => $data->count(),
            'Terverifikasi' => $verified->count(),
            'Menunggu Verifikasi' => $pending->count(),
            'Ditolak' => $rejected->count(),
            'Total Nominal (Rp)' => 'Rp ' . number_format($verified->sum('jumlah_bayar'), 0, ',', '.'),
            'Periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y')
        ];
    }

    private function previewLaporanPelanggan($start, $end)
    {
        $data = Customer::with(['user'])
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $this->dataLaporan = $data;
        
        $aktif = $data->where('status_aktif', true);
        $nonAktif = $data->where('status_aktif', false);

        $this->summaryData = [
            'Total Pelanggan' => $data->count(),
            'Aktif' => $aktif->count(),
            'Non-Aktif' => $nonAktif->count(),
            'Periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y')
        ];
    }

    private function previewLaporanKeuangan($start, $end)
    {
        $tagihan = Tagihan::whereBetween('periode_tagihan', [$start, $end])->get();
        $pembayaran = Pembayaran::whereBetween('tanggal_bayar', [$start, $end])
            ->where('status_verifikasi', 'verified')
            ->get();

        $this->dataLaporan = [
            'tagihan' => $tagihan,
            'pembayaran' => $pembayaran
        ];

        $lunas = $tagihan->where('status_pembayaran', 'lunas');
        $belumBayar = $tagihan->where('status_pembayaran', 'belum_bayar');
        $telat = $tagihan->where('status_pembayaran', 'telat');

        $this->summaryData = [
            'Total Tagihan (Rp)' => 'Rp ' . number_format($tagihan->sum('total_tagihan'), 0, ',', '.'),
            'Total Pembayaran (Rp)' => 'Rp ' . number_format($pembayaran->sum('jumlah_bayar'), 0, ',', '.'),
            'Tagihan Lunas' => $lunas->count(),
            'Tagihan Belum Bayar' => $belumBayar->count(),
            'Tagihan Telat' => $telat->count(),
            'Periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y')
        ];
    }

    public function generatePDF()
    {
        $this->validate();
        $this->isGenerating = true;

        try {
            $start = Carbon::parse($this->periode_mulai);
            $end = Carbon::parse($this->periode_selesai);

            // Generate data untuk PDF
            $this->preview();

            $data = [
                'judul' => $this->judul,
                'jenis_laporan' => $this->jenis_laporan,
                'periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y'),
                'data' => $this->dataLaporan,
                'summary' => $this->summaryData,
                'generated_at' => now()->format('d M Y H:i:s'),
                'generated_by' => Auth::user()->name
            ];

            $pdf = PDF::loadView('exports.laporan-pdf', $data);
            
            // Simpan file
            $filename = 'laporan_' . $this->jenis_laporan . '_' . now()->format('Ymd_His') . '.pdf';
            $filePath = 'laporan/' . $filename;
            
            // Simpan ke storage
            \Storage::disk('public')->put($filePath, $pdf->output());

            // Simpan ke database
            $laporan = Laporan::create([
                'judul' => $this->judul,
                'jenis_laporan' => $this->jenis_laporan,
                'periode_mulai' => $start,
                'periode_selesai' => $end,
                'file_path' => $filePath,
                'parameters' => [
                    'judul' => $this->judul,
                    'periode' => $data['periode']
                ],
                'generated_by' => Auth::id()
            ]);

            session()->flash('message', 'Laporan PDF berhasil digenerate: ' . $filename);
            $this->closeModal();

        } catch (\Exception $e) {
            session()->flash('error', 'Error generating PDF: ' . $e->getMessage());
        }

        $this->isGenerating = false;
    }

    public function generateExcel()
    {
        $this->validate();
        $this->isGenerating = true;

        try {
            $start = Carbon::parse($this->periode_mulai);
            $end = Carbon::parse($this->periode_selesai);

            $filename = 'laporan_' . $this->jenis_laporan . '_' . now()->format('Ymd_His') . '.xlsx';
            
            // Simpan ke database
            $laporan = Laporan::create([
                'judul' => $this->judul,
                'jenis_laporan' => $this->jenis_laporan,
                'periode_mulai' => $start,
                'periode_selesai' => $end,
                'file_path' => 'exports/' . $filename,
                'parameters' => [
                    'judul' => $this->judul,
                    'periode' => $start->format('d M Y') . ' - ' . $end->format('d M Y')
                ],
                'generated_by' => Auth::id()
            ]);

            // Export Excel
            return Excel::download(new LaporanExport(
                $this->jenis_laporan,
                $start,
                $end,
                $this->judul
            ), $filename);

        } catch (\Exception $e) {
            session()->flash('error', 'Error generating Excel: ' . $e->getMessage());
        }

        $this->isGenerating = false;
    }

    public function download($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        if ($laporan->file_path && \Storage::disk('public')->exists($laporan->file_path)) {
            return response()->download(storage_path('app/public/' . $laporan->file_path));
        }

        session()->flash('error', 'File laporan tidak ditemukan.');
    }

    public function delete($id)
    {
        $laporan = Laporan::find($id);
        
        // Hapus file jika ada
        if ($laporan->file_path && \Storage::disk('public')->exists($laporan->file_path)) {
            \Storage::disk('public')->delete($laporan->file_path);
        }
        
        $laporan->delete();
        session()->flash('message', 'Laporan berhasil dihapus.');
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->reset([
            'judul', 'jenis_laporan', 'periode_mulai', 'periode_selesai', 'laporan_id',
            'dataLaporan', 'summaryData'
        ]);
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'jenisFilter'])) {
            $this->resetPage();
        }
    }
}