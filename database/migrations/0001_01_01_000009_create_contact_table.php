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
        Schema::create('kontak', function (Blueprint $table) {

            $table->id();
            $table->string('daerah',100);
            $table->string('jalan',150);
            $table->string('kontak_kantor',15)->nullable();
            $table->string('kontak_person',15)->nullable();
            $table->string('nama_kontak_person',100)->nullable();
            $table->string('email',100)->nullable();
            $table->text('maps')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontak');
    }
};