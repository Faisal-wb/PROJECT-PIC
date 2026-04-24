<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komentars', function (Blueprint $table) {
            $table->id('id_komen');
            $table->text('isi_komen');
            $table->date('tanggal');
            $table->foreignId('id_user')->constrained('users');
            $table->foreignId('id_info')->constrained('informasis', 'id_info');
            $table->foreignId('id_admin')->constrained('users');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('komentars');
    }
};
