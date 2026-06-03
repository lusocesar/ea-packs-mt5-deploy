<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->index(['user_id', 'is_active']);
            $table->index('product_id');
            $table->index('order_id');
            $table->index('is_built');
        });

        Schema::table('license_activations', function (Blueprint $table) {
            $table->index('license_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'is_active']);
            $table->dropIndex(['product_id']);
            $table->dropIndex(['order_id']);
            $table->dropIndex(['is_built']);
        });

        Schema::table('license_activations', function (Blueprint $table) {
            $table->dropIndex(['license_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });
    }
};
