<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Crée 'id' comme clé primaire
            $table->string('email')->unique();
            $table->string('password');
            $table->string('user_name');
            $table->timestamps(); // Crée created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};