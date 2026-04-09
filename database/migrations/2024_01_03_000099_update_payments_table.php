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
        Schema::table('payments', function (Blueprint $table) {
            // Add new columns for payment proof and verification
            if (!Schema::hasColumn('payments', 'proof_path')) {
                $table->string('proof_path')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('payments', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('proof_path');
            }
            if (!Schema::hasColumn('payments', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('verified_at');
            }

            // Update method enum to include COD
            if (!Schema::hasColumn('payments', 'method')) {
                $table->enum('method', ['credit_card', 'debit_card', 'bank_transfer', 'e_wallet', 'cod'])->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['proof_path', 'verified_at', 'verified_by']);
        });
    }
};
