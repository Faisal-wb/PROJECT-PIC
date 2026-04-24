<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_info';

    protected $fillable = [
        'judul',
        'isi_info',
        'tanggal',
    ];

    public function komentars()
    {
        return $this->hasMany(Komentar::class, 'id_info', 'id_info');
    }
}
