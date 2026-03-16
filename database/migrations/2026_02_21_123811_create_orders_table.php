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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_Order');
            $table->foreignId('Client_id')->constrained('clients', 'id_Client')->onDelete('cascade');
            $table->foreignId('Car_id')->constrained('cars', 'id_car')->onDelete('cascade');
            $table->date('Order_Date');
            $table->string('Status');
            $table->string('Total_Amount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
