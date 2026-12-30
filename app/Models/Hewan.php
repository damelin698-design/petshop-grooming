<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $fillable = ['jenis_hewan', 'nama_hewan', 'pemilik_id', 'tanggal_grooming'];
    public $timestamps = false;
    protected $guarded = [];
    protected $primaryKey = 'id';

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id');
    }

    public function dataHewan()
    {
        $hewan = Hewan::with('pemilik')
                      ->select('hewan.jenis_hewan', 'hewan.nama_hewan', 'hewan.pemilik_id', 'hewan.tanggal_grooming')
                      ->get();

        return $hewan;
    }
}
