<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0610_record', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('bill_to');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->text('invoice_note')->nullable();
            $table->string('location_name');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0610_record');
    }
};
