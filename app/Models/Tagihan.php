<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan'; // ⬅️ tambahkan ini


    protected $fillable = [
        'pemakaian_id',
        'customer_id',
        'periode_tagihan',
        'pemakaian_meter',
        'harga_per_meter',
        'beban_tetap',
        'total_tagihan',
        'status_pembayaran',
        'batas_bayar',
        'tanggal_bayar',
        'catatan'
    ];

    protected $casts = [
        'periode_tagihan' => 'date',
        'batas_bayar' => 'date',
        'tanggal_bayar' => 'date',
        'pemakaian_meter' => 'decimal:2',
        'harga_per_meter' => 'decimal:2',
        'beban_tetap' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
    ];

    // Relationship dengan pemakaian
    public function pemakaian()
    {
        return $this->belongsTo(Pemakaian::class);
    }

    // Relationship dengan customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Scope untuk tagihan belum bayar
    public function scopeBelumBayar($query)
    {
        return $query->where('status_pembayaran', 'belum_bayar');
    }

    // Scope untuk tagihan lunas
    public function scopeLunas($query)
    {
        return $query->where('status_pembayaran', 'lunas');
    }

    // Scope untuk periode tertentu
    public function scopePeriode($query, $bulan, $tahun)
    {
        return $query->whereYear('periode_tagihan', $tahun)
                    ->whereMonth('periode_tagihan', $bulan);
    }

    // Method untuk menandai lunas
    public function markAsLunas($tanggal_bayar = null)
    {
        $this->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => $tanggal_bayar ?? now(),
        ]);
    }

    // Method untuk menandai belum bayar
    public function markAsBelumBayar()
    {
        $this->update([
            'status_pembayaran' => 'belum_bayar',
            'tanggal_bayar' => null,
        ]);
    }

    // Accessor untuk status pembayaran
    public function getStatusPembayaranTextAttribute()
    {
        $status = [
            'belum_bayar' => 'Belum Bayar',
            'lunas' => 'Lunas',
            'telat' => 'Telat'
        ];

        return $status[$this->status_pembayaran] ?? $this->status_pembayaran;
    }

    // Method untuk cek apakah tagihan telat
    public function getIsTelatAttribute()
    {
        return $this->status_pembayaran === 'belum_bayar' && now()->gt($this->batas_bayar);
    }

    // Method untuk generate nomor tagihan
    public function getNomorTagihanAttribute()
    {
        return 'TGH-' . $this->periode_tagihan->format('Ym') . '-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    // Tambahkan relationship ke pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    // Method untuk cek apakah sudah ada pembayaran
    public function getSudahBayarAttribute()
    {
        return $this->pembayaran && $this->pembayaran->status_verifikasi === 'verified';
    }

    // Method untuk membuat pembayaran
    public function buatPembayaran($data)
    {
        return Pembayaran::create(array_merge($data, [
            'tagihan_id' => $this->id,
            'customer_id' => $this->customer_id,
            'kode_pembayaran' => Pembayaran::generateKodePembayaran(),
        ]));
    }

}