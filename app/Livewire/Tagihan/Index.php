<?php

namespace App\Livewire\Tagihan;

use App\Models\Tagihan;
use App\Models\Pemakaian;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Response; // TAMBAHKAN INI
use Barryvdh\DomPDF\Facade\Pdf;


class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $statusFilter = '';
    public $bulanFilter = '';
    public $tahunFilter = '';
    public $selectedTagihan = []; // Untuk menyimpan ID tagihan yang dipilih
    public $selectAll = false;


    public function mount()
    {
        $this->bulanFilter = date('m');
        $this->tahunFilter = date('Y');
    }

    public function render()
    {
        $tagihan = Tagihan::with(['customer', 'pemakaian'])
            ->when($this->search, function ($query) {
                return $query->whereHas('customer', function ($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                      ->orWhere('nomer_pelanggan', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status_pembayaran', $this->statusFilter);
            })
            ->when($this->bulanFilter, function ($query) {
                return $query->whereMonth('periode_tagihan', $this->bulanFilter);
            })
            ->when($this->tahunFilter, function ($query) {
                return $query->whereYear('periode_tagihan', $this->tahunFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.tagihan.index', compact('tagihan'))
            ->layout('layouts.app');
    }

    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter', 'bulanFilter', 'tahunFilter']);
        $this->bulanFilter = date('m');
        $this->tahunFilter = date('Y');
        $this->resetPage();
    }

    public function generateTagihanForPemakaian($pemakaianId)
    {
        try {
            $pemakaian = Pemakaian::findOrFail($pemakaianId);
            
            if ($pemakaian->status !== 'confirmed') {
                session()->flash('error', 'Pemakaian belum dikonfirmasi. Tidak dapat generate tagihan.');
                return;
            }

            $pemakaian->generateTagihan();
            session()->flash('message', 'Tagihan berhasil digenerate untuk pemakaian ini.');

        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function generateAllTagihan()
    {
        try {
            $pemakaian = Pemakaian::confirmed()
                ->whereDoesntHave('tagihan')
                ->get();

            $count = 0;
            foreach ($pemakaian as $item) {
                $item->generateTagihan();
                $count++;
            }

            session()->flash('message', "Berhasil generate $count tagihan.");

        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function markAsLunas($id)
    {
        $tagihan = Tagihan::find($id);
        $tagihan->markAsLunas();
        session()->flash('message', 'Tagihan berhasil ditandai sebagai lunas.');
    }

    public function markAsBelumBayar($id)
    {
        $tagihan = Tagihan::find($id);
        $tagihan->markAsBelumBayar();
        session()->flash('message', 'Tagihan berhasil ditandai sebagai belum bayar.');
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter', 'bulanFilter', 'tahunFilter'])) {
            $this->resetPage();
        }
    }

    public function getTahunOptions()
    {
        return Tagihan::selectRaw('YEAR(periode_tagihan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();
    }

    public function cetakTagihan()
    {
        try {
            // Jika ada tagihan yang dipilih, ambil berdasarkan ID yang dipilih
            if (!empty($this->selectedTagihan)) {
                $tagihan = Tagihan::with(['customer', 'pemakaian.pegawai.user'])
                    ->whereIn('id', $this->selectedTagihan)
                    ->get();
            } else {
                // Jika tidak ada yang dipilih, ambil semua yang difilter
                $tagihan = Tagihan::with(['customer', 'pemakaian.pegawai.user'])
                    ->when($this->search, function ($query) {
                        return $query->whereHas('customer', function ($q) {
                            $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                              ->orWhere('nomer_pelanggan', 'like', '%' . $this->search . '%');
                        });
                    })
                    ->when($this->statusFilter, function ($query) {
                        return $query->where('status_pembayaran', $this->statusFilter);
                    })
                    ->when($this->bulanFilter, function ($query) {
                        return $query->whereMonth('periode_tagihan', $this->bulanFilter);
                    })
                    ->when($this->tahunFilter, function ($query) {
                        return $query->whereYear('periode_tagihan', $this->tahunFilter);
                    })
                    ->get();
            }

            if ($tagihan->isEmpty()) {
                session()->flash('error', 'Tidak ada data tagihan untuk dicetak.');
                return;
            }

            $data = [
                'tagihan' => $tagihan,
                'tanggal_cetak' => now()->format('d/m/Y'),
                'user' => auth()->user(),
            ];

            $pdf = Pdf::loadView('exports.cetak-pdf', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('margin-top', 2)
                ->setOption('margin-bottom', 2)
                ->setOption('margin-left', 2)
                ->setOption('margin-right', 2);

            return Response::streamDownload(
                function () use ($pdf) {
                    echo $pdf->output();
                },
                'tagihan-pamsimas-' . date('Y-m-d') . '.pdf'
            );

            // return $pdf->stream('tagihan-pamsimas-' . date('Y-m-d') . '.pdf');


        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

        // Method untuk select all tagihan yang terlihat
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedTagihan = $this->tagihan->pluck('id')->toArray();
        } else {
            $this->selectedTagihan = [];
        }
    }



}