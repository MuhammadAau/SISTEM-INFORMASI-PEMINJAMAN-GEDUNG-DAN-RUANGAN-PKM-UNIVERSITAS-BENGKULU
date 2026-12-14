<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->enum('type', ['Gedung', 'Ruangan']);
            $table->string('name');
            $table->integer('capacity');
            $table->json('facilities');
            $table->enum('condition', ['Baik', 'Rusak']);
            $table->enum('status', ['Tersedia', 'Dipinjam']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
