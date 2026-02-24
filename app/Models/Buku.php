<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'kode',
        'judul',
        'pengarang',
        'penerbit',
        'tahun',
        'cover',
    ];
    public function transaksi(){
        return $this->hasMany(Transaksi::class);
    }
}