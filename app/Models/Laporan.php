<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    /** @use HasFactory<\Database\Factories\LaporanFactory> */
    use HasFactory;

      protected $fillable = [
        'user_id',
        'kategori_id',
        'admin_id',
        'lokasi',
        'deskripsi',
        'foto',
        'tanggapan',
        'status',
        'diterima_pada',
        'ditanggapi_pada',
        'selesai_pada'
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }

    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }
    
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

}
