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
        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id(); // كود القضية (تلقائي)
            $table->date('case_date')->nullable(); // تاريخ القضية
            $table->string('case_number')->nullable(); // رقم القضية
            $table->string('case_name')->nullable(); // اسم القضية
            $table->string('client_name')->nullable(); // اسم العميل
            $table->string('client_phone')->nullable(); // رقم الجوال
            $table->string('client_address')->nullable(); // عنوان العميل
            $table->string('client_id_number')->nullable(); // رقم الهوية
            $table->string('court_name')->nullable(); // اسم المحكمة
            $table->enum('case_status', ['open', 'closed', 'suspended'])->default('open'); // حالة القضية
            $table->date('first_session')->nullable(); // الجلسة الأولى
            $table->string('session_location')->nullable(); // مكان الجلسة
            $table->time('session_time')->nullable(); // وقت الجلسة
            $table->string('judicial_demand')->nullable(); // الطلب القضائي
            $table->text('notes')->nullable(); // ملاحظات عامة
            $table->json('documents')->nullable(); // الوثائق (مصفوفة JSON لتخزين أسماء الملفات)
            $table->boolean('archived')->default(false); // هل تم الانتهاء
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
