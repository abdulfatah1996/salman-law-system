<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('price_offers', function (Blueprint $table) {
            $table->id();

            $table->string('offer_number')->unique();      // رقم التسعيرة
            $table->date('offer_date');                    // تاريخ التسعيرة
            $table->string('client_name');                 // اسم العميل
            $table->string('phone')->nullable();           // رقم الهاتف
            $table->string('status')->default('جديد');     // الحالة
            $table->decimal('total_value', 10, 2)->default(0);        // القيمة الإجمالية
            $table->decimal('discount_value', 10, 2)->default(0);     // قيمة الخصم
            $table->decimal('net_value', 10, 2)->default(0);          // صافي القيمة
            $table->text('notes')->nullable();                         // ملاحظات

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_offers');
    }
};
