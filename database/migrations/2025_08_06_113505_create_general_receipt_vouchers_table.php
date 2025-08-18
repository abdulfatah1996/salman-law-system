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
        Schema::create('general_receipt_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();           // رقم السند
            $table->date('receipt_date');                         // تاريخ السند
            $table->string('received_from');                      // استلمنا من السيد
            $table->decimal('amount', 10, 2);                     // المبلغ
            $table->enum('payment_method', ['cash', 'cheque', 'bank_transfer'])->nullable(); // طريقة الدفع
            $table->string('description')->nullable();            // مقابل
            $table->string('cheque_number')->nullable();          // رقم الشيك
            $table->string('bank_name')->nullable();              // اسم البنك
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete(); // أنشئ بواسطة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_receipt_vouchers');
    }
};
