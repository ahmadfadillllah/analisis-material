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
        Schema::create('history_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->boolean('statusenabled')->default(1);
            $table->string('uuid_history_reference')->nullable();
            $table->integer('transaksi_id')->nullable();
            $table->string('tanggal')->nullable();
            $table->string('tujuan')->nullable();
            $table->string('material')->nullable();
            $table->string('nama_material')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_transaksi');
    }
};
