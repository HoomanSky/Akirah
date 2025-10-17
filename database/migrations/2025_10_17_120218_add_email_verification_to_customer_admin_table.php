<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailVerificationToCustomerAdminTable extends Migration
{
    public function up()
    {
        Schema::table('customer_admin', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->string('email_verification_token')->nullable()->after('email_verified_at');
            $table->timestamp('email_verification_token_created_at')->nullable()->after('email_verification_token');
        });
    }

    public function down()
    {
        Schema::table('customer_admin', function (Blueprint $table) {
            $table->dropColumn([
                'email_verified_at',
                'email_verification_token', 
                'email_verification_token_created_at'
            ]);
        });
    }
}