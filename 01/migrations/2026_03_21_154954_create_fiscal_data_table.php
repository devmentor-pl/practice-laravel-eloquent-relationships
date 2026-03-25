<?php

use App\Models\Invoice;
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
        Schema::create('fiscal_data', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Invoice::class)->constrained('invoices')->cascadeOnDelete()->unique();
            $table->string('receipt_number');
            $table->string('fiscal_hash');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiscal_data');
    }
};
