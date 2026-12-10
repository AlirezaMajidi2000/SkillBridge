
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialist_profile', function (Blueprint $table) {
            $table->id();

            // ارتباط با حساب کاربری
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // اطلاعات فردی و شغلی
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('organization', 150)->nullable();
            $table->string('job_title', 120)->nullable();
            $table->string('employment_status')->nullable();

            // تحصیلات و تخصص
            $table->string('degree')->nullable();
            $table->string('field_of_study', 150)->nullable();
            $table->string('university', 150)->nullable();
            $table->string('main_specialty')->nullable();

            // سوابق و مهارت‌ها
            $table->json('industry_experience')->nullable();
            $table->json('work_experience')->nullable();
            $table->text('skills_summary')->nullable();
            $table->string('cv_file_id')->nullable();

            // زمینه‌های همکاری
            $table->json('collaboration_services')->nullable();
            $table->string('work_modes')->nullable();
            $table->string('availability')->nullable();
            $table->string('weekly_hours')->nullable();
            $table->text('additional_info')->nullable();

            // تأیید نهایی
            $table->boolean('profile_consent')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialist_profile');
    }
};
