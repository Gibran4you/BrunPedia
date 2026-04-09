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
        Schema::table('orders', function (Blueprint $table) {
            // Tambah kolom untuk alamat pengiriman dan informasi kontak
            $table->string('customer_name')->after('user_id')->nullable();
            $table->string('customer_phone')->after('customer_name')->nullable();
            $table->text('shipping_address')->after('customer_phone')->nullable();
            $table->string('city')->after('shipping_address')->nullable();
            $table->string('postal_code')->after('city')->nullable();

            // Ubah status enum menjadi lebih lengkap
            $table->text('notes')->change(); // Pastikan sudah ada, jika belum jangan perlu
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'customer_phone', 'shipping_address', 'city', 'postal_code']);
        });
    }
};
