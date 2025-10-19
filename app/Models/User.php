<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    // Helper methods untuk check role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPegawai()
    {
        return $this->role === 'pegawai';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }








 // Tambahkan SCOPE methods untuk query statis
    public function scopeCustomer($query)
    {
        return $query->where('role', 'customer');
    }

    public function scopePegawai($query)
    {
        return $query->where('role', 'pegawai');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }


         // Relationship dengan Pegawai
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
    }

    // Relationship dengan Customer (akan kita buat nanti)
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }






}


