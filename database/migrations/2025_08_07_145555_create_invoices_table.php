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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_case_id')->nullable()->constrained('legal_cases')->nullOnDelete();
            $table->string('invoice_number')->unique();           // رقم الفاتورة
            $table->date('invoice_date');                         // تاريخ الفاتورة
            $table->enum('status', ['بانتظار السداد', 'مدفوعة'])->default('بانتظار السداد');
            $table->string('client_name');                        // اسم العميل
            $table->string('client_phone')->nullable();           // رقم الجوال
            $table->decimal('discount', 10, 2)->default(0);       // الخصم
            $table->decimal('total', 10, 2)->default(0);          // المجموع قبل الخصم
            $table->decimal('net_total', 10, 2)->default(0);      // بعد الخصم
            $table->text('notes')->nullable();                    // ملاحظات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
