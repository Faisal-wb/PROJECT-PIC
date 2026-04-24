<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_todo extends Model
{
    /** @use HasFactory<\Database\Factories\TbTodoFactory> */
    use HasFactory;

    protected $fillable = ['judul', 'kategori_id', 'deskripsi', 'status'];

    public function kategori() // <function untuk relasi dari todo 1 ke kategori banyak
    {
        return $this->belongsTo(tb_kategori::class, 'kategori_id');
    }
}
