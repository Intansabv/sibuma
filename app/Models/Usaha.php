<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usaha extends Model
{
    protected $table = 'usaha';

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'jenis_usaha',
        'alamat',
        'no_telp',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Pendapatan
    public function pendapatan()
    {
        return $this->hasMany(Pendapatan::class);
    }
}