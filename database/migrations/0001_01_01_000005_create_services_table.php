<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layananjasa', function (Blueprint $table) {
            $table->id();
            $table->string('layanan', 50); // varchar 50
            $table->text('detail');
            $table->text('deskripsi');
            $table->string('slug')->unique();
            $table->string('icon', 50);
            $table->timestamps();
             
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layananjasa');
    }
};