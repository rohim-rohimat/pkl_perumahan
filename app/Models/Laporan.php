<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan'; // sesuai migration
    public $timestamps = true; // karena pakai created_at & updated_at

    protected $fillable = [
        'judul',
        'isi',
        'dibuat_oleh',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
