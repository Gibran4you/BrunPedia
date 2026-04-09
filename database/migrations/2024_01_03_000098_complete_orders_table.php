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
            // Add order number
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->nullable()->after('user_id');
            }

            // Add payment status
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->enum('payment_status', ['unpaid', 'paid', 'pending_verification', 'pending_delivery'])->default('unpaid')->after('status');
            }

            // Add payment method
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->enum('payment_method', ['bank_transfer', 'ewallet', 'cod'])->nullable()->after('payment_status');
            }

            // Add recipient info
            if (!Schema::hasColumn('orders', 'recipient_name')) {
                $table->string('recipient_name')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->nullable()->after('recipient_name');
            }
            if (!Schema::hasColumn('orders', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('orders', 'city')) {
                $table->string('city')->nullable()->after('address');
            }
            if (!Schema::hasColumn('orders', 'province')) {
                $table->string('province')->nullable()->after('city');
            }
            if (!Schema::hasColumn('orders', 'postal_code')) {
                $table->string('postal_code')->nullable()->after('province');
            }

            // Add subtotal and total_amount
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->nullable()->after('postal_code');
            }
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 12, 2)->nullable()->after('subtotal');
            }

            // Add tracking dates
            if (!Schema::hasColumn('orders', 'processing_date')) {
                $table->timestamp('processing_date')->nullable()->after('total_amount');
            }
            if (!Schema::hasColumn('orders', 'shipped_date')) {
                $table->timestamp('shipped_date')->nullable()->after('processing_date');
            }
            if (!Schema::hasColumn('orders', 'delivered_date')) {
                $table->timestamp('delivered_date')->nullable()->after('shipped_date');
            }

            // Update status enum
            // Note: This might need special handling depending on database
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'order_number',
                'payment_status',
                'payment_method',
                'recipient_name',
                'phone',
                'address',
                'city',
                'province',
                'postal_code',
                'subtotal',
                'total_amount',
                'processing_date',
                'shipped_date',
                'delivered_date'
            ];
            $table->dropColumn($columns);
        });
    }
};
