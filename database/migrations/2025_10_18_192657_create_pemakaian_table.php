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
            Schema::create('pemakaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->date('periode_bulan'); // Format: Y-m-01 (tanggal 1 setiap bulan)
            $table->decimal('meteran_bulan_lalu', 10, 2);
            $table->decimal('meteran_bulan_ini', 10, 2);
            $table->decimal('pemakaian_meter', 10, 2)->storedAs('meteran_bulan_ini - meteran_bulan_lalu');
            $table->foreignId('pegawai_id')->constrained('pegawai')->onDelete('cascade');
            $table->enum('status', ['pending', 'confirmed', 'ditolak'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
            
            // Unique constraint untuk mencegah duplikasi data bulanan per customer
            $table->unique(['customer_id', 'periode_bulan']);
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemakaian');
    }
};
