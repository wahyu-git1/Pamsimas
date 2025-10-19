<?php

namespace App\Livewire\Pembayaran;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class PembayaranManagement extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $tagihan_id, $metode_pembayaran, $jumlah_bayar, $tanggal_bayar, $bukti_bayar, $catatan;
    public $pembayaran_id;
    public $search = '';
    public $statusFilter = '';
    public $metodeFilter = '';
    public $isOpen = false;
    public $isEdit = false;
    public $isVerification = false;

    protected function rules()
    {
        $rules = [
            'tagihan_id' => 'required|exists:tagihan,id',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris,payment_gateway',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'catatan' => 'nullable|string',
        ];

        if ($this->metode_pembayaran !== 'tunai') {
            $rules['bukti_bayar'] = 'required|image|max:2048';
        }

        return $rules;
    }

    public function render()
    {
        $pembayaran = Pembayaran::with(['tagihan', 'customer', 'verifier'])
            ->when($this->search, function ($query) {
                return $query->where('kode_pembayaran', 'like', '%' . $this->search . '%')
                             ->orWhereHas('customer', function ($q) {
                                 $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                                   ->orWhere('nomer_pelanggan', 'like', '%' . $this->search . '%');
                             });
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status_verifikasi', $this->statusFilter);
            })
            ->when($this->metodeFilter, function ($query) {
                return $query->where('metode_pembayaran', $this->metodeFilter);
            })
            ->latest()
            ->paginate(10);

        $tagihan = Tagihan::where('status_pembayaran', 'belum_bayar')
            ->orWhere('status_pembayaran', 'telat')
            ->with('customer')
            ->get();

        return view('livewire.pembayaran.pembayaranManagement', compact('pembayaran', 'tagihan'))
            ->layout('layouts.app');
    }

    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter', 'metodeFilter']);
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isEdit = false;
        $this->isVerification = false;
        $this->tanggal_bayar = now()->format('Y-m-d');
        $this->openModal();
    }

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        $this->pembayaran_id = $id;
        $this->tagihan_id = $pembayaran->tagihan_id;
        $this->metode_pembayaran = $pembayaran->metode_pembayaran;
        $this->jumlah_bayar = $pembayaran->jumlah_bayar;
        $this->tanggal_bayar = $pembayaran->tanggal_bayar->format('Y-m-d');
        $this->catatan = $pembayaran->catatan;
        
        $this->isEdit = true;
        $this->isVerification = false;
        $this->openModal();
    }

    public function verify($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        $this->pembayaran_id = $id;
        $this->tagihan_id = $pembayaran->tagihan_id;
        $this->metode_pembayaran = $pembayaran->metode_pembayaran;
        $this->jumlah_bayar = $pembayaran->jumlah_bayar;
        $this->tanggal_bayar = $pembayaran->tanggal_bayar->format('Y-m-d');
        $this->catatan = $pembayaran->catatan;
        
        $this->isEdit = false;
        $this->isVerification = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        try {
            $tagihan = Tagihan::find($this->tagihan_id);

            // Cek apakah jumlah bayar sesuai dengan tagihan
            if ($this->jumlah_bayar < $tagihan->total_tagihan) {
                session()->flash('error', 'Jumlah pembayaran kurang dari total tagihan.');
                return;
            }

            $data = [
                'tagihan_id' => $this->tagihan_id,
                'customer_id' => $tagihan->customer_id,
                'metode_pembayaran' => $this->metode_pembayaran,
                'jumlah_bayar' => $this->jumlah_bayar,
                'tanggal_bayar' => $this->tanggal_bayar,
                'catatan' => $this->catatan,
                'status_verifikasi' => $this->metode_pembayaran === 'tunai' ? 'verified' : 'pending',
            ];

            // Handle upload bukti bayar
            if ($this->bukti_bayar) {
                $data['bukti_bayar'] = $this->bukti_bayar->store('bukti-bayar', 'public');
            }

            // Jika tunai, langsung verifikasi
            if ($this->metode_pembayaran === 'tunai') {
                $data['verified_by'] = Auth::id();
                $data['verified_at'] = now();
            }

            if ($this->isEdit) {
                $pembayaran = Pembayaran::find($this->pembayaran_id);
                
                // Hapus bukti bayar lama jika ada upload baru
                if ($this->bukti_bayar && $pembayaran->bukti_bayar) {
                    \Storage::disk('public')->delete($pembayaran->bukti_bayar);
                }
                
                $pembayaran->update($data);
            } else {
                $data['kode_pembayaran'] = \App\Models\Pembayaran::generateKodePembayaran();
                Pembayaran::create($data);
            }

            // Jika tunai, update status tagihan
            if ($this->metode_pembayaran === 'tunai') {
                $tagihan->update([
                    'status_pembayaran' => 'lunas',
                    'tanggal_bayar' => $this->tanggal_bayar
                ]);
            }

            session()->flash('message', 
                $this->isEdit ? 'Pembayaran berhasil diupdate.' : 'Pembayaran berhasil dicatat.');

            $this->closeModal();
            $this->resetInputFields();

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    public function verifyPayment()
    {
        $this->validate([
            'catatan' => 'nullable|string',
        ]);

        try {
            $pembayaran = Pembayaran::find($this->pembayaran_id);
            $pembayaran->verify(Auth::id(), $this->catatan);

            session()->flash('message', 'Pembayaran berhasil diverifikasi.');
            $this->closeModal();
            $this->resetInputFields();

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    public function rejectPayment()
    {
        $this->validate([
            'catatan' => 'required|string',
        ]);

        try {
            $pembayaran = Pembayaran::find($this->pembayaran_id);
            $pembayaran->reject(Auth::id(), $this->catatan);

            session()->flash('message', 'Pembayaran berhasil ditolak.');
            $this->closeModal();
            $this->resetInputFields();

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $pembayaran = Pembayaran::find($id);
        
        // Hapus bukti bayar jika ada
        if ($pembayaran->bukti_bayar) {
            \Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }
        
        $pembayaran->delete();
        session()->flash('message', 'Pembayaran berhasil dihapus.');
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
            'tagihan_id', 'metode_pembayaran', 'jumlah_bayar', 'tanggal_bayar', 
            'bukti_bayar', 'catatan', 'pembayaran_id'
        ]);
    }

    // Reset page ketika filter berubah
    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter', 'metodeFilter'])) {
            $this->resetPage();
        }
    }

    // Auto-set jumlah bayar ketika tagihan dipilih
    public function updatedTagihanId($value)
    {
        if ($value) {
            $tagihan = Tagihan::find($value);
            if ($tagihan) {
                $this->jumlah_bayar = $tagihan->total_tagihan;
            }
        }
    }
}