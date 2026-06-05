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
        Schema::create('returs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('paket_id')->unique();
            $table->text('alasan');
            $table->boolean('label_dicetak')->default(false);
            $table->timestamp('tgl_retur')->useCurrent();
            $table->string('no_resi_retur', 50)->nullable();
            $table->enum('status', ['MENUNGGU', 'DIKIRIM', 'SELESAI'])->default('MENUNGGU');
            $table->timestamps();

            $table->foreign('paket_id')->references('id')->on('pakets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returs');
    }
};
