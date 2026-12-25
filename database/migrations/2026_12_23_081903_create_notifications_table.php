
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {

            // رقم الإشعار
            $table->id();

            // رقم المستخدم المستلم
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // عنوان الإشعار
            $table->string('title', 255);

            // محتوى الإشعار
            $table->text('message');

            // نوع الإشعار
            $table->string('type', 50);

            // حالة القراءة
            $table->boolean('is_read')
                ->default(false);

            // تاريخ إنشاء الإشعار
            $table->timestamp('created_at')
                ->useCurrent();

            // تحسين سرعة استعلامات الإشعارات
            $table->index(['user_id', 'is_read']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
