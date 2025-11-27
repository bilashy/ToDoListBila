<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('todolist_id')->constrained('to_do_lists')->onDelete('cascade');
            $table->string('nama');
            $table->enum('status', ['selesai', 'belum'])->default('belum');
            $table->date('deadline');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_tugas');
    }
};
