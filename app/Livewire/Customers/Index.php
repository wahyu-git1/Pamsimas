<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $nama_lengkap, $email, $password, $password_confirmation;
    public $alamat, $no_telp, $rt_rw, $kelurahan, $kecamatan;
    public $customer_id;
    public $search = '';
    public $statusFilter = '';
    public $isOpen = false;
    public $isEdit = false;

    protected function rules()
    {
        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        if ($this->isEdit) {
            $rules['email'] = 'required|string|email|max:255|unique:users,email,' . $this->customer_id . ',id,deleted_at,NULL';
            $rules['password'] = ['nullable', 'confirmed', Rules\Password::defaults()];
        }

        return $rules;
    }

    public function render()
    {
        $customers = Customer::with('user')
            ->when($this->search, function ($query) {
                return $query->where('nama_lengkap', 'like', '%' . $this->search . '%')
                             ->orWhere('nomer_pelanggan', 'like', '%' . $this->search . '%')
                             ->orWhere('alamat', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter !== '', function ($query) {
                return $query->where('status_aktif', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.customers.index', compact('customers'))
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
        $customer = Customer::with('user')->findOrFail($id);
        
        $this->customer_id = $id;
        $this->nama_lengkap = $customer->nama_lengkap;
        $this->email = $customer->user->email;
        $this->alamat = $customer->alamat;
        $this->no_telp = $customer->no_telp;
        $this->rt_rw = $customer->rt_rw;
        $this->kelurahan = $customer->kelurahan;
        $this->kecamatan = $customer->kecamatan;
        
        $this->isEdit = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            // Create User
            $user = User::create([
                'name' => $this->nama_lengkap,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'customer',
            ]);

            // Create Customer
            Customer::create([
                'user_id' => $user->id,
                'nama_lengkap' => $this->nama_lengkap,
                'alamat' => $this->alamat,
                'no_telp' => $this->no_telp,
                'rt_rw' => $this->rt_rw,
                'kelurahan' => $this->kelurahan,
                'kecamatan' => $this->kecamatan,
                'status_aktif' => true,
            ]);
        });

        session()->flash('message', 
            $this->isEdit ? 'Customer berhasil diupdate.' : 'Customer berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function update()
    {
        $this->validate();

        \DB::transaction(function () {
            $customer = Customer::find($this->customer_id);
            $user = $customer->user;

            $userData = [
                'name' => $this->nama_lengkap,
                'email' => $this->email,
            ];

            if ($this->password) {
                $userData['password'] = Hash::make($this->password);
            }

            $user->update($userData);

            $customer->update([
                'nama_lengkap' => $this->nama_lengkap,
                'alamat' => $this->alamat,
                'no_telp' => $this->no_telp,
                'rt_rw' => $this->rt_rw,
                'kelurahan' => $this->kelurahan,
                'kecamatan' => $this->kecamatan,
            ]);
        });

        session()->flash('message', 'Customer berhasil diupdate.');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        $customer = Customer::find($id);
        $user = $customer->user;

        // Hapus customer dan user (soft delete)
        $customer->delete();
        $user->delete();

        session()->flash('message', 'Customer berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $customer = Customer::find($id);
        $customer->update(['status_aktif' => !$customer->status_aktif]);

        session()->flash('message', 'Status customer berhasil diubah.');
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
            'nama_lengkap', 'email', 'password', 'password_confirmation',
            'alamat', 'no_telp', 'rt_rw', 'kelurahan', 'kecamatan', 'customer_id'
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