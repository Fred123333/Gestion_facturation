<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accountant_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('reference')->nullable();          // code article
            $table->text('description')->nullable();
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('default_vat_rate', 5, 2)->default(19.25); // TVA Cameroun
            $table->string('unit')->default('unité');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
