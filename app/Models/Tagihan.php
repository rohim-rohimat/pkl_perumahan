<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_unit',
        'jenis_tagihan',
        'jumlah',
        'tanggal_tagihan',
        'status_pembayaran',
    ];

    public function unit()
    {
        return $this->belongsTo(UnitRumah::class, 'id_unit', 'id_unit');
    }
}
