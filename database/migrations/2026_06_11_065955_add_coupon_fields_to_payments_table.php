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

        $table->string('coupon_code')
              ->nullable()
              ->after('amount');

        $table->decimal('original_amount', 10, 2)
              ->nullable()
              ->after('coupon_code');

        $table->decimal('discount_amount', 10, 2)
              ->default(0)
              ->after('original_amount');

        $table->decimal('final_amount', 10, 2)
              ->nullable()
              ->after('discount_amount');

    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('payments', function (Blueprint $table) {

        $table->dropColumn([
            'coupon_code',
            'original_amount',
            'discount_amount',
            'final_amount'
        ]);

    });
}
};
