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
        Schema::create('transaksi_peminjamen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('peralatan_id');
            $table->integer('jumlah');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->string('status')->default('dipinjam');
            $table->timestamps();

            $table->foreign('user_id')
            ->references('id')
            ->on('users')
            ->restrictOnDelete()
            ->cascadeOnUpdate();

            $table->foreign('peralatan_id')
            ->references('id')
            ->on('peralatans')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_peminjamen');
    }
};
