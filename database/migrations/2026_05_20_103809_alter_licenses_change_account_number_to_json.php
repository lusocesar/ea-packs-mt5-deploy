<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            // Drop old singular column
            $table->dropColumn('account_number');
        });

        Schema::table('licenses', function (Blueprint $table) {
            // Add new plural JSON column
            $table->json('account_numbers')->nullable()->after('license_key');
        });
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->dropColumn('account_numbers');
        });

        Schema::table('licenses', function (Blueprint $table) {
            $table->string('account_number')->nullable()->after('license_key');
        });
    }
};
