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
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->unsignedTinyInteger('commission_rate')->default(20);
            $table->unsignedBigInteger('total_earnings_cents')->default(0);
            $table->unsignedInteger('total_referrals')->default(0);
            $table->unsignedBigInteger('balance_cents')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('paypal_email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliates');
    }
};
