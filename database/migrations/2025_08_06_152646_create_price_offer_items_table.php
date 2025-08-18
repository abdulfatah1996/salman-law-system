<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceOfferItemsTable extends Migration
{
    public function up(): void
    {
        Schema::create('price_offer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_offer_id')->constrained()->onDelete('cascade');
            $table->string('description');         // البيان
            $table->integer('quantity')->default(1); // الكمية
            $table->decimal('unit_price', 10, 2);  // سعر الوحدة
            $table->decimal('total', 12, 2)->default(0);       // الإجمالي (quantity * unit_price)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_offer_items');
    }
}
