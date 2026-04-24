<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_komen';

    protected $fillable = [
        'isi_komen',
        'tanggal',
        'id_user',
        'id_info',
        'id_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function informasi()
    {
        return $this->belongsTo(Informasi::class, 'id_info', 'id_info');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
}
