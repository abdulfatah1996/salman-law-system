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
        Schema::create('payment_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number')->unique();           // رقم السند
            $table->date('payment_date');                         // تاريخ السند
            $table->string('to');                                 // دُفع إلى
            $table->foreignId('legal_case_id')->nullable()->constrained('legal_cases')->nullOnDelete(); // اسم القضية
            $table->decimal('amount', 10, 2);                     // المبلغ
            $table->enum('payment_method', ['cash', 'cheque', 'bank_transfer'])->nullable(); // طريقة الدفع
            $table->string('description')->nullable();           // مقابل
            $table->string('cheque_number')->nullable();         // رقم الشيك
            $table->string('bank_name')->nullable();             // اسم البنك
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete(); // أنشئ بواسطة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_vouchers');
    }
};
