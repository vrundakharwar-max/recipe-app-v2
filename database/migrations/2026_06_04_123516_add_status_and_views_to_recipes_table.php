<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {

            $table->enum(
                'status',
                [
                    'pending',
                    'approved',
                    'rejected'
                ]
            )->default('pending');

            $table->integer('views')
                  ->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {

            $table->dropColumn('status');

            $table->dropColumn('views');

        });
    }
};