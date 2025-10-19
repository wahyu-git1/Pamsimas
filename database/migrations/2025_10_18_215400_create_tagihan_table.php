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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemakaian_id')->constrained('pemakaian')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->date('periode_tagihan'); // Format: Y-m-01
            $table->decimal('pemakaian_meter', 10, 2);
            $table->decimal('harga_per_meter', 12, 2);
            $table->decimal('beban_tetap', 12, 2);
            $table->decimal('total_tagihan', 12, 2);
            $table->enum('status_pembayaran', ['belum_bayar', 'lunas', 'telat'])->default('belum_bayar');
            $table->date('batas_bayar');
            $table->date('tanggal_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            
            // Index untuk pencarian cepat
            $table->index(['customer_id', 'status_pembayaran']);
            $table->index('periode_tagihan');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
