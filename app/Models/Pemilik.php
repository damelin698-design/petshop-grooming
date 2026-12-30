<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    use HasFactory;
    protected $table = 'pemilik';
    protected $fillable = ['nama', 'alamat', 'no_hp', 'j_hewan'];
    public $timestamps = false;
    protected $primaryKey = 'id';

    public function hewan(){
        return $this->belongsTo(Hewan::class, 'id');
    }
}
