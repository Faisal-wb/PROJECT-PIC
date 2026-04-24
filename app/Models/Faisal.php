<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faisal extends Model
{
    /** @use HasFactory<\Database\Factories\FaisalFactory> */
    use HasFactory;

    protected $fillable = ['faisal'];

    protected $guarded = ['id'];
}
