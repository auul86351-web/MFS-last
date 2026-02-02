<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('company_name')->nullable()->after('phone');
            $table->string('cr_number')->nullable()->after('company_name');
            $table->string('vat_number')->nullable()->after('cr_number');
            $table->string('account_type')->nullable()->after('vat_number'); // merchant/vendor
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'company_name', 'cr_number', 'vat_number', 'account_type']);
        });
    }
};

