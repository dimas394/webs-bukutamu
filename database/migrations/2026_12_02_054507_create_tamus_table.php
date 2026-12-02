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
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 100)->nullable();
            $table->string('telepon', 25);
            $table->string('instansi', 150);
            $table->text('keperluan');
            $table->string('bertemu_dengan', 100);
            $table->date('tanggal_kunjungan');
            $table->text('catatan')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->timestamps();

            $table->index('tanggal_kunjungan');
            $table->index('instansi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
