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
            $table->boolean('payment_confirmed')->default(false)->after('payment_proof');
            $table->boolean('receipt_issued')->default(false)->after('payment_confirmed');
            $table->string('receipt_file')->nullable()->after('receipt_issued');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_confirmed', 'receipt_issued', 'receipt_file']);
        });
    }
};
