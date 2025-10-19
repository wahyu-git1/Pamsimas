<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran'; // ⬅️ tambahkan ini


    protected $fillable = [
        'tagihan_id',
        'customer_id',
        'metode_pembayaran',
        'kode_pembayaran',
        'jumlah_bayar',
        'tanggal_bayar',
        'bukti_bayar',
        'status_verifikasi',
        'verified_by',
        'verified_at',
        'catatan'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'verified_at' => 'datetime',
        'jumlah_bayar' => 'decimal:2',
    ];

    // Relationship dengan tagihan
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    // Relationship dengan customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship dengan user yang verifikasi
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scope untuk pembayaran pending
    public function scopePending($query)
    {
        return $query->where('status_verifikasi', 'pending');
    }

    // Scope untuk pembayaran verified
    public function scopeVerified($query)
    {
        return $query->where('status_verifikasi', 'verified');
    }

    // Scope untuk pembayaran rejected
    public function scopeRejected($query)
    {
        return $query->where('status_verifikasi', 'rejected');
    }

    // Method untuk verifikasi pembayaran
    public function verify($verifiedBy, $catatan = null)
    {
        $this->update([
            'status_verifikasi' => 'verified',
            'verified_by' => $verifiedBy,
            'verified_at' => now(),
            'catatan' => $catatan
        ]);

        // Update status tagihan menjadi lunas
        $this->tagihan->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => $this->tanggal_bayar
        ]);
    }

    // Method untuk reject pembayaran
    public function reject($verifiedBy, $catatan = null)
    {
        $this->update([
            'status_verifikasi' => 'rejected',
            'verified_by' => $verifiedBy,
            'verified_at' => now(),
            'catatan' => $catatan
        ]);
    }

    // Method untuk generate kode pembayaran
    public static function generateKodePembayaran()
    {
        $prefix = 'PAY';
        $date = now()->format('Ymd');
        
        do {
            $random = strtoupper(substr(uniqid(), -6));
            $kode = "{$prefix}{$date}{$random}";
        } while (self::where('kode_pembayaran', $kode)->exists());
        
        return $kode;
    }

    // Accessor untuk status verifikasi
    public function getStatusVerifikasiTextAttribute()
    {
        $status = [
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak'
        ];

        return $status[$this->status_verifikasi] ?? $this->status_verifikasi;
    }

    // Accessor untuk metode pembayaran
    public function getMetodePembayaranTextAttribute()
    {
        $metode = [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            'payment_gateway' => 'Payment Gateway'
        ];

        return $metode[$this->metode_pembayaran] ?? $this->metode_pembayaran;
    }

    // Method untuk cek apakah pembayaran lunas
    public function getIsLunasAttribute()
    {
        return $this->status_verifikasi === 'verified';
    }
}