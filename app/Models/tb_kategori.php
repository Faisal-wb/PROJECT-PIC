<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_kategori extends Model
{
    /** @use HasFactory<\Database\Factories\TbKategoriFactory> */
    use HasFactory;

    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function todos() // <function untuk relasi dari kategori banyak  ke todo 1
    {
        return $this->hasMany(tb_todo::class, 'kategori_id');
    }
}
