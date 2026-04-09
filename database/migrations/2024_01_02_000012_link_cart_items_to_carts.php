<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $tbl) {
            $tbl->dropForeign(['user_id']); // Drop foreign key first
            $tbl->dropUnique(['user_id', 'book_id']); // Then drop unique index
            $tbl->foreignId('cart_id')->after('id')->nullable()->constrained()->onDelete('cascade');
        });

        \DB::statement("UPDATE cart_items SET cart_id = (SELECT id FROM carts WHERE user_id = cart_items.user_id LIMIT 1) WHERE cart_id IS NULL");

        Schema::table('cart_items', function (Blueprint $tbl) {
            $tbl->dropColumn('user_id');
            $tbl->unique(['cart_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $tbl) {
            $tbl->foreignId('user_id')->constrained()->onDelete('cascade');
            $tbl->dropUnique(['cart_id', 'book_id']);
            $tbl->dropForeign(['cart_id']);
            $tbl->dropColumn('cart_id');
            $tbl->unique(['user_id', 'book_id']);
        });
    }
};
