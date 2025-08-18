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
        Schema::create('receipt_vouchers', function (Blueprint $table) {
            $table->id(); // رقم السند
            $table->string('receipt_number')->nullable(); // رقم السند (يمكن توليده تلقائيًا)
            $table->date('receipt_date')->nullable(); // تاريخ السند
            $table->foreignId('legal_case_id')->nullable()->constrained('legal_cases')->nullOnDelete(); // اسم القضية
            $table->decimal('amount', 10, 2)->default(0); // المبلغ
            $table->enum('payment_method', ['cash', 'cheque', 'bank_transfer'])->nullable(); // طريقة الدفع
            $table->string('description')->nullable(); // مقابل
            $table->string('bank_name')->nullable(); // اسم البنك
            $table->string('cheque_number')->nullable(); // رقم الشيك
            $table->string('attachment')->nullable(); // مرفق السند (اختياري)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // أنشئ بواسطة
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_vouchers');
    }
};
