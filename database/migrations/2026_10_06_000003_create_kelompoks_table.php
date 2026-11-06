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
        Schema::create('kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('no_register')->unique();
            $table->string('nama_kelompok');
            $table->string('jenis_kelompok')->default('Nelayan'); // Nelayan, Pengolahan Hasil Ikan, Budidaya Ikan
            $table->foreignId('desa_id')->nullable()->constrained('desas')->nullOnDelete();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('status')->default('Aktif'); // Aktif, Tidak Aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompoks');
    }
};
