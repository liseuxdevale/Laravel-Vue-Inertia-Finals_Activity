<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: inventories
     * Relationship: One product → One inventory (hasOne / belongsTo)
     */
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->unique() // enforces hasOne / belongsTo (1:1)
                  ->constrained('products')
                  ->onDelete('cascade');
            $table->integer('quantity_on_hand')->default(0);
            $table->integer('quantity_reserved')->default(0); // reserved for pending orders
            $table->integer('quantity_available')->virtualAs('quantity_on_hand - quantity_reserved');
            $table->integer('reorder_level')->default(10);    // alert threshold
            $table->integer('reorder_quantity')->default(50); // suggested reorder qty
            $table->integer('max_stock_level')->default(500);
            $table->string('warehouse_location', 100)->nullable(); // e.g. "A-01-B"
            $table->string('bin_location', 50)->nullable();
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamp('last_counted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
