<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftarDataOrtu extends Model
{
    protected $table = 'pendaftar_data_ortu';
    protected $primaryKey = 'pendaftar_id';
    public $incrementing = false;
    
    protected $fillable = [
        'pendaftar_id',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'wali_hp',
        'nama_sekolah',
        'kabupaten',
        'nilai_rata'
    ];

    protected $casts = [
        'nilai_rata' => 'decimal:2'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}