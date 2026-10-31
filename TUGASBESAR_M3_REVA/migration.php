<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->date('tanggal');
            $table->string('lokasi', 150);
            $table->unsignedInteger('kapasitas');
            $table->enum('status', ['Draft', 'Dibuka', 'Selesai'])->default('Draft');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
