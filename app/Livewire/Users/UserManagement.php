<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Models\Pegawai;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

class UserManagement extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties untuk form
    public $name, $email, $password, $password_confirmation, $role;
    public $nip, $jabatan, $no_telp, $alamat; // untuk pegawai
    public $nama_lengkap, $alamat_customer, $no_telp_customer, $rt_rw, $kelurahan, $kecamatan; // untuk customer
    
    public $user_id;
    public $search = '';
    public $roleFilter = ''; // TAMBAHKAN PROPERTY UNTUK FILTER ROLE
    public $isOpen = false;
    public $isEdit = false;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'role' => 'required|in:admin,pegawai,customer',
        ];

        if (!$this->isEdit) {
            $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
        } else {
            $rules['email'] = 'required|string|email|max:255|unique:users,email,' . $this->user_id;
            $rules['password'] = ['nullable', 'confirmed', Rules\Password::defaults()];
        }

        // Rules untuk pegawai
        if ($this->role === 'pegawai') {
            $rules['jabatan'] = 'required|string|max:255';
            $rules['nip'] = 'nullable|string|max:20|unique:pegawai,nip';
        }

        // Rules untuk customer
        if ($this->role === 'customer') {
            $rules['nama_lengkap'] = 'required|string|max:255';
            $rules['alamat_customer'] = 'required|string';
        }

        return $rules;
    }

    public function render()
    {
        $users = User::when($this->search, function ($query) {
            return $query->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('email', 'like', '%' . $this->search . '%');
        })
        ->when($this->roleFilter, function ($query) {
            return $query->where('role', $this->roleFilter);
        })
        ->latest()->paginate(10);

        return view('livewire.users.user-management', compact('users'))
            ->layout('layouts.app');
    }

    // TAMBAHKAN METHOD UNTUK RESET FILTER
    public function resetFilters()
    {
        $this->reset(['search', 'roleFilter']);
        $this->resetPage();
    }

    // TAMBAHKAN METHOD UNTUK APPLY FILTER
    public function applyFilter()
    {
        $this->resetPage();
    }

    // Method lainnya tetap sama...
    public function create()
    {
        $this->resetInputFields();
        $this->isEdit = false;
        $this->openModal();
    }

    public function edit($id)
    {
        $user = User::with(['pegawai', 'customer'])->findOrFail($id);
        
        $this->user_id = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;

        // Load data pegawai jika role pegawai
        if ($user->isPegawai() && $user->pegawai) {
            $this->nip = $user->pegawai->nip;
            $this->jabatan = $user->pegawai->jabatan;
            $this->no_telp = $user->pegawai->no_telp;
            $this->alamat = $user->pegawai->alamat;
        }

        // Load data customer jika role customer
        if ($user->isCustomer() && $user->customer) {
            $this->nama_lengkap = $user->customer->nama_lengkap;
            $this->alamat_customer = $user->customer->alamat;
            $this->no_telp_customer = $user->customer->no_telp;
            $this->rt_rw = $user->customer->rt_rw;
            $this->kelurahan = $user->customer->kelurahan;
            $this->kecamatan = $user->customer->kecamatan;
        }

        $this->isEdit = true;
        $this->openModal();
    }

    public function store()
    {
        $this->validate();

        \DB::transaction(function () {
            // Create User
            // Cek dan ubah email jika tidak valid (tidak mengandung '@')
            $email = $this->email;
            if (!str_contains($email, '@')) {
                $email = $email . '@pamsimas.id';
            }
            $userData = [
                'name' => $this->name,
                'email' => $email,
                'role' => $this->role,
            ];

            if ($this->password) {
                $userData['password'] = Hash::make($this->password);
            }

            $user = User::create($userData);

            // Create Pegawai jika role pegawai
            if ($this->role === 'pegawai') {
                Pegawai::create([
                    'user_id' => $user->id,
                    'nip' => $this->nip,
                    'jabatan' => $this->jabatan,
                    'no_telp' => $this->no_telp,
                    'alamat' => $this->alamat,
                ]);
            }

            // Create Customer jika role customer
            if ($this->role === 'customer') {
                Customer::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $this->nama_lengkap,
                    'alamat' => $this->alamat_customer,
                    'no_telp' => $this->no_telp_customer,
                    'rt_rw' => $this->rt_rw,
                    'kelurahan' => $this->kelurahan,
                    'kecamatan' => $this->kecamatan,
                ]);
            }
        });

        session()->flash('message', 
            $this->isEdit ? 'User berhasil diupdate.' : 'User berhasil dibuat.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {
            $user = User::find($this->user_id);
 

            $userData = [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
            ];

            if ($this->password) {
                $userData['password'] = Hash::make($this->password);
            }

            $user->update($userData);

            // Update atau Create Pegawai
            if ($this->role === 'pegawai') {
                $pegawaiData = [
                    'nip' => $this->nip,
                    'jabatan' => $this->jabatan,
                    'no_telp' => $this->no_telp,
                    'alamat' => $this->alamat,
                ];

                if ($user->pegawai) {
                    $user->pegawai->update($pegawaiData);
                } else {
                    Pegawai::create(array_merge(['user_id' => $user->id], $pegawaiData));
                }

                // Hapus customer data jika ada
                if ($user->customer) {
                    $user->customer->delete();
                }
            }

            // Update atau Create Customer
            if ($this->role === 'customer') {
                $customerData = [
                    'nama_lengkap' => $this->nama_lengkap,
                    'alamat' => $this->alamat_customer,
                    'no_telp' => $this->no_telp_customer,
                    'rt_rw' => $this->rt_rw,
                    'kelurahan' => $this->kelurahan,
                    'kecamatan' => $this->kecamatan,
                ];

                if ($user->customer) {
                    $user->customer->update($customerData);
                } else {
                    Customer::create(array_merge(['user_id' => $user->id], $customerData));
                }

                // Hapus pegawai data jika ada
                if ($user->pegawai) {
                    $user->pegawai->delete();
                }
            }

            // Jika role admin, hapus data pegawai dan customer
            if ($this->role === 'admin') {
                if ($user->pegawai) $user->pegawai->delete();
                if ($user->customer) $user->customer->delete();
            }
        });

        session()->flash('message', 'User berhasil diupdate.');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        User::find($id)->delete();
        session()->flash('message', 'User berhasil dihapus.');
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
            'name', 'email', 'password', 'password_confirmation', 'role',
            'nip', 'jabatan', 'no_telp', 'alamat',
            'nama_lengkap', 'alamat_customer', 'no_telp_customer', 'rt_rw', 'kelurahan', 'kecamatan',
            'user_id'
        ]);
    }

    // Reset form ketika role berubah
    public function updatedRole()
    {
        $this->reset([
            'nip', 'jabatan', 'no_telp', 'alamat',
            'nama_lengkap', 'alamat_customer', 'no_telp_customer', 'rt_rw', 'kelurahan', 'kecamatan'
        ]);
    }

    // Reset filter ketika search atau roleFilter berubah
    public function updated($property)
    {
        if (in_array($property, ['search', 'roleFilter'])) {
            $this->resetPage();
        }
    }
}
