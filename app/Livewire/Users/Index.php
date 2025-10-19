<?php

namespace App\Livewire\Users;


use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'name';
    public $sortAsc = true;

    // Form properties
    public $showForm = false;
    public $formType = 'create'; // 'create' or 'edit'
    public $userId = null;
    public $name = '';
    public $email = '';
    public $password = '';
    public $role = 'customer';
    public $nip = '';
    public $jabatan = '';
    public $no_telp = '';
    public $alamat = '';
    
    protected $rules = [
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|min:8',
    'role' => 'required|in:admin,pegawai,customer',
    'nip' => 'nullable|string|max:20',
    'jabatan' => 'required_if:role,pegawai|string|max:100',
    'no_telp' => 'nullable|string|max:15',
    'alamat' => 'nullable|string',
    ];


    public function render()
    {
        $users = User::with(['pegawai'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('role', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
            ->paginate($this->perPage);

        return view('livewire.users.index', compact('users'))
            ->layout('layouts.app');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function create()
    {
        $this->resetForm();
        $this->formType = 'create';
        $this->showForm = true;
    }

    public function edit($userId)
    {
        $user = User::with('pegawai')->findOrFail($userId);
        
        $this->formType = 'edit';
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = ''; // Reset password

        // Jika user adalah pegawai, load data pegawai
        if ($user->pegawai) {
            $this->nip = $user->pegawai->nip;
            $this->jabatan = $user->pegawai->jabatan;
            $this->no_telp = $user->pegawai->no_telp;
            $this->alamat = $user->pegawai->alamat;
        }

        $this->showForm = true;
    }


        public function save()
    {
        if ($this->formType === 'edit') {
            $this->rules['email'] = 'required|email|unique:users,email,' . $this->userId;
            $this->rules['password'] = 'nullable|min:8';
        }

        $this->validate();

        try {
            \DB::transaction(function () {
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'role' => $this->role,
                ];

                if ($this->password) {
                    $userData['password'] = Hash::make($this->password);
                }

                if ($this->formType === 'create') {
                    $user = User::create($userData);
                    
                    // Jika role adalah pegawai, buat data pegawai
                    if ($this->role === 'pegawai') {
                        Pegawai::create([
                            'user_id' => $user->id,
                            'nip' => $this->nip,
                            'jabatan' => $this->jabatan,
                            'no_telp' => $this->no_telp,
                            'alamat' => $this->alamat,
                        ]);
                    }
                } else {
                    $user = User::findOrFail($this->userId);
                    $user->update($userData);

                    // Update atau create data pegawai
                    if ($this->role === 'pegawai') {
                        if ($user->pegawai) {
                            $user->pegawai->update([
                                'nip' => $this->nip,
                                'jabatan' => $this->jabatan,
                                'no_telp' => $this->no_telp,
                                'alamat' => $this->alamat,
                            ]);
                        } else {
                            Pegawai::create([
                                'user_id' => $user->id,
                                'nip' => $this->nip,
                                'jabatan' => $this->jabatan,
                                'no_telp' => $this->no_telp,
                                'alamat' => $this->alamat,
                            ]);
                        }
                    } else {
                        // Jika role bukan pegawai, hapus data pegawai jika ada
                        if ($user->pegawai) {
                            $user->pegawai->delete();
                        }
                    }
                }
            });

            $this->resetForm();
            $this->showForm = false;
            session()->flash('message', 'User berhasil ' . ($this->formType === 'create' ? 'ditambahkan' : 'diperbarui'));

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete($userId)
    {
        try {
            $user = User::findOrFail($userId);
            
            // Prevent admin from deleting themselves
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Tidak dapat menghapus akun sendiri.');
                return;
            }

            $user->delete();
            session()->flash('message', 'User berhasil dihapus.');

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    
    public function resetForm()
    {
        $this->reset([
            'userId', 'name', 'email', 'password', 'role',
            'nip', 'jabatan', 'no_telp', 'alamat'
        ]);
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

}
