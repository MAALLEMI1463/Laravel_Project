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
        Schema::table('client_email_verifications', function (Blueprint $table) {
            $table->timestamp('expired_at')->change();
        });
    }

    public function down(): void
    {
        Schema::table('client_email_verifications', function (Blueprint $table) {
            $table->date('expired_at')->change();
        });
    }
};
