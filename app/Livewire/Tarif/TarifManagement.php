<?php

namespace App\Livewire\Tarif;


use App\Models\Tarif;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class TarifManagement extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $harga_per_meter, $beban_tetap, $berlaku_mulai;
    public $tarif_id;
    public $search = '';
    public $statusFilter = ''; // Filter by status aktif/tidak
    public $isOpen = false;
    public $isEdit = false;

    protected function rules()
    {
        return [
            'harga_per_meter' => 'required|numeric|min:0',
            'beban_tetap' => 'required|numeric|min:0',
            'berlaku_mulai' => 'required|date|after_or_equal:today',
        ];
    }

    public function render()
    {
        $tarifs = Tarif::with('creator')
            ->when($this->search, function ($query) {
                return $query->where('berlaku_mulai', 'like', '%' . $this->search . '%')
                             ->orWhere('harga_per_meter', 'like', '%' . $this->search . '%')
                             ->orWhere('beban_tetap', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter !== '', function ($query) {
                return $query->where('is_active', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.tarif.tarif-management', compact('tarifs'))
            ->layout('layouts.app');
    }

    // Reset filters
    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isEdit = false;
        $this->openModal();
    }

    public function edit($id)
    {
        $tarif = Tarif::findOrFail($id);
        $this->tarif_id = $id;
        $this->harga_per_meter = $tarif->harga_per_meter;
        $this->beban_tetap = $tarif->beban_tetap;
        $this->berlaku_mulai = $tarif->berlaku_mulai->format('Y-m-d');
        
        $this->isEdit = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        \DB::transaction(function () {
            $tarif = Tarif::create([
                'harga_per_meter' => $this->harga_per_meter,
                'beban_tetap' => $this->beban_tetap,
                'berlaku_mulai' => $this->berlaku_mulai,
                'created_by' => Auth::id(),
                'is_active' => true
            ]);

            // Nonaktifkan tarif lama dan aktifkan yang baru
            $tarif->activate();
        });

        session()->flash('message', 
            $this->isEdit ? 'Tarif berhasil diupdate.' : 'Tarif berhasil ditambahkan dan diaktifkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function update()
    {
        $this->validate();

        $tarif = Tarif::find($this->tarif_id);
        $tarif->update([
            'harga_per_meter' => $this->harga_per_meter,
            'beban_tetap' => $this->beban_tetap,
            'berlaku_mulai' => $this->berlaku_mulai,
        ]);

        session()->flash('message', 'Tarif berhasil diupdate.');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        $tarif = Tarif::find($id);
        
        // Cek apakah tarif sedang aktif
        if ($tarif->is_active) {
            session()->flash('error', 'Tidak dapat menghapus tarif yang sedang aktif.');
            return;
        }

        $tarif->delete();
        session()->flash('message', 'Tarif berhasil dihapus.');
    }

    public function activate($id)
    {
        $tarif = Tarif::find($id);
        $tarif->activate();

        session()->flash('message', 'Tarif berhasil diaktifkan.');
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
            'harga_per_meter', 'beban_tetap', 'berlaku_mulai', 'tarif_id'
        ]);
    }

    // Reset page ketika filter berubah
    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter'])) {
            $this->resetPage();
        }
    }
}