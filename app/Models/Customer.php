<?php
// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nomer_pelanggan',
        'nama_lengkap',
        'alamat',
        'no_telp',
        'rt_rw',
        'kelurahan',
        'kecamatan',
        'status_aktif'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // TAMBAHKAN RELATIONSHIP KE PEMAKAIAN
    public function pemakaian()
    {
        return $this->hasMany(Pemakaian::class);
    }

    // Method untuk mendapatkan pemakaian terakhir
    public function getPemakaianTerakhir()
    {
        return $this->pemakaian()->latest('periode_bulan')->first();
    }

    // Auto generate nomer pelanggan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            if (empty($customer->nomer_pelanggan)) {
                $year = date('Y');
                $lastCustomer = self::where('nomer_pelanggan', 'like', "PAM{$year}%")
                    ->orderBy('nomer_pelanggan', 'desc')
                    ->first();
                
                $nextNumber = $lastCustomer ? 
                    (int) substr($lastCustomer->nomer_pelanggan, 7) + 1 : 1;
                
                $customer->nomer_pelanggan = "PAM{$year}" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}