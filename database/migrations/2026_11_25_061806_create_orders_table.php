<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('number')->unique();
            $table->string('status')->default('new');
            $table->string('delivery_method');
            $table->string('delivery_address')->nullable();
            $table->string('payment_method');
            $table->text('comment')->nullable();
            $table->decimal('total', 10, 2);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    


    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
