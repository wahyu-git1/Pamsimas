<?php
// app/Models/Tarif.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;
    protected $table = 'tarifs';


    protected $fillable = [
        'harga_per_meter',
        'beban_tetap',
        'berlaku_mulai',
        'created_by',
        'is_active'
    ];

    protected $casts = [
        'harga_per_meter' => 'decimal:2',
        'beban_tetap' => 'decimal:2',
        'berlaku_mulai' => 'date',
        'is_active' => 'boolean'
    ];

    // Relationship dengan user yang membuat tarif
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scope untuk tarif aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk tarif yang berlaku pada tanggal tertentu
    public function scopeBerlakuPada($query, $date)
    {
        return $query->where('berlaku_mulai', '<=', $date)
                    ->orderBy('berlaku_mulai', 'desc');
    }

    // Method untuk mendapatkan tarif yang berlaku saat ini
    public static function getTarifSekarang()
    {
        // dd('masuk sini');
        return self::active()
                  ->berlakuPada(now())
                  ->first();
    }

    // Method untuk menonaktifkan tarif lain saat mengaktifkan yang baru
    public function activate()
    {
        // Nonaktifkan semua tarif
        self::query()->update(['is_active' => false]);
        
        // Aktifkan tarif ini
        $this->update(['is_active' => true]);
    }

    // Format currency helper
    public function getHargaPerMeterFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_meter, 0, ',', '.');
    }

    public function getBebanTetapFormattedAttribute()
    {
        return 'Rp ' . number_format($this->beban_tetap, 0, ',', '.');
    }
}