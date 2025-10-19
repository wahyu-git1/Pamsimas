<?php

namespace App\Livewire\Pemakaian;

use App\Models\Pemakaian;
use App\Models\Customer;
use App\Models\Pegawai;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $customer_id, $periode_bulan, $meteran_bulan_lalu, $meteran_bulan_ini;
    public $pemakaian_id;
    public $search = '';
    public $statusFilter = '';
    public $bulanFilter = '';
    public $tahunFilter = '';
    public $isOpen = false;
    public $isEdit = false;

    protected function rules()
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'periode_bulan' => 'required|date_format:Y-m',
            'meteran_bulan_lalu' => 'required|numeric|min:0',
            'meteran_bulan_ini' => 'required|numeric|min:'.$this->meteran_bulan_lalu,
        ];
    }

    public function mount()
    {
        // Set default filter bulan dan tahun ke bulan ini
        $this->bulanFilter = date('m');
        $this->tahunFilter = date('Y');
    }

    public function render()
    {
        $pemakaian = Pemakaian::with(['customer', 'pegawai.user'])
            ->when($this->search, function ($query) {
                return $query->whereHas('customer', function ($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                      ->orWhere('nomer_pelanggan', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->when($this->bulanFilter, function ($query) {
                return $query->whereMonth('periode_bulan', $this->bulanFilter);
            })
            ->when($this->tahunFilter, function ($query) {
                return $query->whereYear('periode_bulan', $this->tahunFilter);
            })
            ->latest()
            ->paginate(10);

        $customers = Customer::where('status_aktif', true)->get();
        // dd($customers);
        $currentPegawai = Pegawai::where('user_id', Auth::id())->first();
            // dd($currentPegawai);
        return view('livewire.pemakaian.index', compact('pemakaian', 'customers', 'currentPegawai'))
            ->layout('layouts.app');
    }

    // Reset filters
    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter', 'bulanFilter', 'tahunFilter']);
        $this->bulanFilter = date('m');
        $this->tahunFilter = date('Y');
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isEdit = false;
        
        // Set default periode ke bulan ini
        $this->periode_bulan = date('Y-m');
        
        $this->openModal();
    }

    public function edit($id)
    {
        $pemakaian = Pemakaian::findOrFail($id);
        
        $this->pemakaian_id = $id;
        $this->customer_id = $pemakaian->customer_id;
        $this->periode_bulan = $pemakaian->periode_bulan->format('Y-m');
        $this->meteran_bulan_lalu = $pemakaian->meteran_bulan_lalu;
        $this->meteran_bulan_ini = $pemakaian->meteran_bulan_ini;
        
        $this->isEdit = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        // Cek apakah sudah ada data untuk periode dan customer yang sama
        $existing = Pemakaian::where('customer_id', $this->customer_id)
            ->where('periode_bulan', $this->periode_bulan . '-01')
            ->exists();

        if ($existing && !$this->isEdit) {
            session()->flash('error', 'Data pemakaian untuk customer dan periode ini sudah ada.');
            return;
        }

        // Dapatkan data pegawai yang login
        $pegawai = Pegawai::where('user_id', Auth::id())->first();
        // dd($pegawai);
        if (!$pegawai) {
            session()->flash('error', 'Anda tidak terdaftar sebagai pegawai.');
            return;
        }

        if ($this->isEdit) {
            // Update existing pemakaian
            $pemakaian = Pemakaian::find($this->pemakaian_id);
            $pemakaian->update([
                'customer_id' => $this->customer_id,
                'periode_bulan' => $this->periode_bulan . '-01',
                'meteran_bulan_lalu' => $this->meteran_bulan_lalu,
                'meteran_bulan_ini' => $this->meteran_bulan_ini,
            ]);
        } else {
            // Create new pemakaian
            Pemakaian::create([
                'customer_id' => $this->customer_id,
                'periode_bulan' => $this->periode_bulan . '-01',
                'meteran_bulan_lalu' => $this->meteran_bulan_lalu,
                'meteran_bulan_ini' => $this->meteran_bulan_ini,
                'pegawai_id' => $pegawai->id,
                'status' => 'confirmed'
            ]);
        }

        session()->flash('message', 
            $this->isEdit ? 'Data pemakaian berhasil diupdate.' : 'Data pemakaian berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        Pemakaian::find($id)->delete();
        session()->flash('message', 'Data pemakaian berhasil dihapus.');
    }

    public function confirm($id)
    {
        $pemakaian = Pemakaian::find($id);
        $pemakaian->update(['status' => 'confirmed']);
        session()->flash('message', 'Data pemakaian berhasil dikonfirmasi.');
    }

    public function reject($id)
    {
        $pemakaian = Pemakaian::find($id);
        $pemakaian->update(['status' => 'ditolak']);
        session()->flash('message', 'Data pemakaian ditolak.');
    }

    // Auto-fill meteran_bulan_lalu ketika customer dan periode dipilih
    public function updatedCustomerId()
    {
        $this->getMeteranBulanLalu();
    }

    public function updatedPeriodeBulan()
    {
        $this->getMeteranBulanLalu();
    }

    private function getMeteranBulanLalu()
    {
        if ($this->customer_id && $this->periode_bulan) {
            $periode = \Carbon\Carbon::createFromFormat('Y-m', $this->periode_bulan);
            $periodeSebelumnya = $periode->subMonth();
            
            $pemakaianSebelumnya = Pemakaian::where('customer_id', $this->customer_id)
                ->where('periode_bulan', $periodeSebelumnya->format('Y-m-01'))
                ->first();

            if ($pemakaianSebelumnya) {
                $this->meteran_bulan_lalu = $pemakaianSebelumnya->meteran_bulan_ini;
            } else {
                $this->meteran_bulan_lalu = 0;
            }
        }
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->reset([
            'customer_id', 'periode_bulan', 'meteran_bulan_lalu', 'meteran_bulan_ini', 'pemakaian_id'
        ]);
    }

    // Reset page ketika filter berubah
    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter', 'bulanFilter', 'tahunFilter'])) {
            $this->resetPage();
        }
    }

    // Method untuk mendapatkan daftar tahun yang tersedia
    public function getTahunOptions()
    {
        return Pemakaian::selectRaw('YEAR(periode_bulan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();
    }
}