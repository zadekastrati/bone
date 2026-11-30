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
        Schema::table('discount_codes', function (Blueprint $table) {
            // For ambassador/influencer-style codes meant to be shared
            // publicly and used by many different customers, rather than the
            // normal single-use batch codes. `used_at`/`used_by_order_id`
            // stay null forever on these — the first-order-only check per
            // customer is what keeps them from being farmed.
            $table->boolean('unlimited_uses')->default(false)->after('percent_off');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discount_codes', function (Blueprint $table) {
            $table->dropColumn('unlimited_uses');
        });
    }
};
