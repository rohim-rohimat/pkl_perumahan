<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Gunakan model User yang sesuai dengan namespace aplikasi Anda
use App\Models\User; 

class UnitRumah extends Model
{
    protected $table = 'unit_rumah';
    protected $primaryKey = 'id_unit';

    protected $fillable = [
        'nama_unit',
        'blok',
        'no_rumah',
        'status',
        // Foreign key yang menghubungkan ke tabel 'users'
        'user_id', 
    ];

    /**
     * Definisi relasi BelongsTo ke model User.
     * Sebuah UnitRumah dimiliki oleh satu User (Penghuni).
     */
    public function penghuni(): BelongsTo
    {
        // Ganti 'Penghuni::class' menjadi 'User::class'
        // Asumsi: foreign key di 'unit_rumah' adalah 'user_id', dan primary key di 'users' adalah 'id'
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getNamaLengkapAttribute()
    {
        return "{$this->nama_unit} - Blok {$this->blok} No {$this->no_rumah}";
    }
}