<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan'; // ⬅️ tambahkan ini

    protected $fillable = [
        'judul',
        'jenis_laporan',
        'periode_mulai',
        'periode_selesai',
        'file_path',
        'parameters',
        'generated_by'
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'parameters' => 'array'
    ];

    // Relationship dengan user yang generate
    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    // Scope untuk jenis laporan tertentu
    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis_laporan', $jenis);
    }

    // Accessor untuk nama file
    public function getNamaFileAttribute()
    {
        return $this->file_path ? basename($this->file_path) : null;
    }

    // Method untuk format periode
    public function getPeriodeFormattedAttribute()
    {
        return $this->periode_mulai->format('d M Y') . ' - ' . $this->periode_selesai->format('d M Y');
    }

    // Method untuk status laporan
    public function getStatusAttribute()
    {
        return $this->file_path ? 'Generated' : 'Draft';
    }
}