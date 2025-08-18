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
        Schema::create('alarms', function (Blueprint $table) {
            $table->id();
            $table->string('title');               // عنوان التنبيه أو المهمة
            $table->text('description')->nullable(); // تفاصيل إضافية
            $table->date('due_date')->nullable();  // تاريخ الانتهاء
            $table->integer('days_before')->default(0); // عدد الأيام قبل التنبيه
            $table->boolean('is_done')->default(false); // تم إنجازه أم لا
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alarms');
    }
};
