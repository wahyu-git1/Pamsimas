<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemakaian extends Model
{
    use HasFactory;

    protected $table = 'pemakaian';

    protected $fillable = [
        'customer_id',
        'periode_bulan',
        'meteran_bulan_lalu',
        'meteran_bulan_ini',
        'pemakaian_meter', // TAMBAHKAN INI
        'pegawai_id',
        'status',
        'catatan'
    ];

    protected $casts = [
        'periode_bulan' => 'date',
        'meteran_bulan_lalu' => 'decimal:2',
        'meteran_bulan_ini' => 'decimal:2',
        'pemakaian_meter' => 'decimal:2',
    ];

    // Boot method untuk auto calculate pemakaian_meter
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($pemakaian) {
    //         $pemakaian->pemakaian_meter = $pemakaian->meteran_bulan_ini - $pemakaian->meteran_bulan_lalu;
    //     });

    //     static::updating(function ($pemakaian) {
    //         $pemakaian->pemakaian_meter = $pemakaian->meteran_bulan_ini - $pemakaian->meteran_bulan_lalu;
    //     });
    // }

    // Relationship dengan customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship dengan pegawai yang input
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    // Relationship dengan user pegawai (melalui pegawai)
    public function userPegawai()
    {
        return $this->hasOneThrough(User::class, Pegawai::class, 'id', 'id', 'pegawai_id', 'user_id');
    }

    // Scope untuk pemakaian yang sudah dikonfirmasi
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    // Scope untuk periode tertentu
    public function scopePeriode($query, $bulan, $tahun)
    {
        return $query->whereYear('periode_bulan', $tahun)
                    ->whereMonth('periode_bulan', $bulan);
    }

    // Method untuk mendapatkan pemakaian bulan sebelumnya
    public static function getPemakaianBulanSebelumnya($customerId, $periode)
    {
        return self::where('customer_id', $customerId)
                  ->where('periode_bulan', '<', $periode)
                  ->orderBy('periode_bulan', 'desc')
                  ->first();
    }

    // Accessor untuk format periode
    public function getPeriodeFormattedAttribute()
    {
        return $this->periode_bulan->format('F Y');
    }

    // Method untuk menghitung total tagihan
    public function hitungTagihan()
    {
        $tarif = \App\Models\Tarif::getTarifSekarang();
        
        if (!$tarif) {
            return 0;
        }

        return ($this->pemakaian_meter * $tarif->harga_per_meter) + $tarif->beban_tetap;
    }


    // Method untuk generate tagihan
    public function generateTagihan()
    {
        $tarif = Tarif::getTarifSekarang();
        // dd($tarif);
        if (!$tarif) {
            throw new \Exception('Tarif belum ditetapkan. Tidak dapat generate tagihan.');
        }

        // Hitung total tagihan
        $totalTagihan = ($this->pemakaian_meter * $tarif->harga_per_meter) + $tarif->beban_tetap;

        // Tentukan batas bayar (misalnya 20 setiap bulan)
        $batasBayar = $this->periode_bulan->copy()->addMonth()->day(20);

        // Cek apakah sudah ada tagihan untuk pemakaian ini
        $existingTagihan = Tagihan::where('pemakaian_id', $this->id)->first();

        if ($existingTagihan) {
            // Update tagihan yang sudah ada
            $existingTagihan->update([
                'pemakaian_meter' => $this->pemakaian_meter,
                'harga_per_meter' => $tarif->harga_per_meter,
                'beban_tetap' => $tarif->beban_tetap,
                'total_tagihan' => $totalTagihan,
                'batas_bayar' => $batasBayar,
            ]);
        } else {
            // Buat tagihan baru
            Tagihan::create([
                'pemakaian_id' => $this->id,
                'customer_id' => $this->customer_id,
                'periode_tagihan' => $this->periode_bulan,
                'pemakaian_meter' => $this->pemakaian_meter,
                'harga_per_meter' => $tarif->harga_per_meter,
                'beban_tetap' => $tarif->beban_tetap,
                'total_tagihan' => $totalTagihan,
                'batas_bayar' => $batasBayar,
                'status_pembayaran' => 'belum_bayar',
            ]);
        }
    }

    // Method untuk cek apakah sudah generate tagihan
    public function hasTagihan()
    {
        return $this->tagihan()->exists();
    }

    // Relationship dengan tagihan (one to one)
    public function tagihan()
    {
        return $this->hasOne(Tagihan::class);
    }

}