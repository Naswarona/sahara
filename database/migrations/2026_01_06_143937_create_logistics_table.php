<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('logistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')
                  ->constrained('donations')
                  ->onDelete('cascade');

            $table->string('item_name');
            $table->integer('quantity');
            $table->string('unit');
            $table->enum('status', ['aman', 'kritis'])->default('aman');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logistics');
    }
};

