<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kembali extends Model
{
    protected $table = 'kembali';
    protected $fillable = ['id_nama_hewan', 'nama_pemilik', 'jenis_grooming', 'tgl_pengambilan', 'status'];
    public $timestamps = false;
    protected $guarded = [];

    public function jenis()
    {
        return $this->belongsTo(Info::class, 'jenis_grooming');
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'id_nama_hewan');
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'nama_pemilik');
    }
}
