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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('category_barangs')->onDelete('cascade');
            $table->string('name');
            $table->string('satuan');
            $table->integer('stock');
            $table->integer('min_stock');
            $table->bigInteger('selling_price');
            $table->bigInteger('purchase_price');
            $table->string('berat');
            $table->string('storage_location');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->enum('delete_at', ['0', '1'])->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
