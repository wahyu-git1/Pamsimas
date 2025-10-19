<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'pegawai'; // ⬅️ tambahkan ini


    protected $fillable = [ 
        'user_id',
        'nip',
        'jabatan',
        'no_telp',
        'alamat'
    ];

    // berelasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pemakaian()
    {
        return $this->hasMany(Pemakaian::class);
    }


}
