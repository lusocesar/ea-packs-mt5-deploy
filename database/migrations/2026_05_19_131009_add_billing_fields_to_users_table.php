<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('billing_name')->nullable()->after('email');
            $table->string('billing_address_line1')->nullable()->after('billing_name');
            $table->string('billing_address_line2')->nullable()->after('billing_address_line1');
            $table->string('billing_city')->nullable()->after('billing_address_line2');
            $table->string('billing_postal_code')->nullable()->after('billing_city');
            $table->char('billing_country', 2)->nullable()->after('billing_postal_code');
            $table->string('billing_vat_id')->nullable()->after('billing_country');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'billing_name',
                'billing_address_line1',
                'billing_address_line2',
                'billing_city',
                'billing_postal_code',
                'billing_country',
                'billing_vat_id',
            ]);
        });
    }
};
