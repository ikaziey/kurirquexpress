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
        Schema::create('pakets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('no_resi', 50)->unique();
            $table->enum('ekspedisi', ['JNE', 'JNT', 'SICEPAT', 'SHOPEE_EXPRESS', 'LAZADA_EXPRESS', 'ANTERAJA', 'NINJA_EXPRESS', 'POS_INDONESIA', 'OTHER']);
            $table->decimal('nilai_cod', 12, 0)->default(0);
            $table->enum('status', ['DITERIMA', 'PENDING_WA', 'SIAP_KIRIM', 'SEDANG_DIKIRIM', 'TERKIRIM', 'RETUR'])->default('DITERIMA');
            $table->uuid('customer_id');
            $table->uuid('manifest_id')->nullable();
            $table->enum('wa_status', ['pending', 'sent', 'delivered', 'read', 'failed', 'replied'])->default('pending');
            $table->timestamp('tgl_diterima')->useCurrent();
            $table->enum('scan_metode', ['kamera', 'usb_scanner', 'manual'])->default('manual');
            $table->decimal('ongkir_lokal', 10, 0)->default(0);
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('manifest_id')->references('id')->on('manifests')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
