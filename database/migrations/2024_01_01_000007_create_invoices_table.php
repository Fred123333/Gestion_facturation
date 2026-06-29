<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();   // numéro auto (FAC-2026-0001)
            $table->string('reference')->nullable();        // référence libre (bon de commande…)
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('issue_date');
            $table->date('due_date')->nullable();
            // brouillon, envoyée, payée, impayée, en retard, annulée
            $table->string('status')->default('draft')->index();
            $table->text('notes')->nullable();
            $table->decimal('subtotal', 14, 2)->default(0);      // total HT avant remise
            $table->decimal('discount_total', 14, 2)->default(0);
            $table->decimal('vat_total', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);          // total TTC
            $table->string('currency', 8)->default('XAF');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
