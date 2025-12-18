<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('todolist', function(Blueprint $table){
            $table->id();
            $table->string('mata_kuliah');
            $table->string('deskripsi');
            $table->string('status_tugas');
            $table->date('tgl_target');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('todo');
    }
};
