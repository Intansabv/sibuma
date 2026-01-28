<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendapatan extends Model
{
    protected $table = 'pendapatan';

    protected $fillable = [
        'usaha_id',
        'bulan',
        'tahun',
        'jumlah_pendapatan',
        'catatan'
    ];

    // Relasi ke Usaha
    public function usaha()
    {
        return $this->belongsTo(Usaha::class);
    }
}