<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Redaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'redaksi';

    protected $fillable = [
        'jabatan',
        'nama',
        'keterangan',
        'urutan',
        'kategori', // Kategori sekarang bisa menerima string apa saja
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer'
    ];

    // Scope untuk kategori - TETAP BERFUNGSI MESKI BUKAN ENUM
    public function scopeKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('jabatan');
    }

    // Scope baru untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%')
              ->orWhere('jabatan', 'like', '%' . $search . '%')
              ->orWhere('keterangan', 'like', '%' . $search . '%')
              ->orWhere('kategori', 'like', '%' . $search . '%');
        });
    }

    // Method untuk mendapatkan semua kategori unik
    public static function getKategoriList()
    {
        return static::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->toArray();
    }

    // Method untuk statistik kategori
    public static function getKategoriStats()
    {
        return static::select('kategori')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get()
            ->keyBy('kategori');
    }
}