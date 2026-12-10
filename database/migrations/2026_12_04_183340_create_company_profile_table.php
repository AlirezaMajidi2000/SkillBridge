
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profile', function (Blueprint $table) {
            $table->id();

            // ارتباط با حساب کاربری مدیر شرکت
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // مرحله اول: اطلاعات پایه
            $table->string('company_name')->nullable();
            $table->string('national_id', 20)->nullable();
            $table->string('registration_number')->nullable();
            $table->unsignedSmallInteger('establishment_year')->nullable();

            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();

            $table->string('ceo_name')->nullable();
            $table->string('contact_mobile', 15)->nullable();
            $table->string('company_email')->nullable();
            $table->string('website_url')->nullable();
            $table->string('logo_file_id')->nullable();

            $table->string('innovation_status')->nullable();
            $table->string('innovation_proof')->nullable();

            // مرحله دوم: فناوری و محصولات
            $table->string('main_domain')->nullable();
            $table->json('secondary_domains')->nullable();
            $table->text('company_summary')->nullable();
            $table->string('development_stage')->nullable();
            $table->json('offerings')->nullable();

            // مرحله سوم: توانمندی‌ها و سوابق
            $table->unsignedInteger('technical_team_size')->nullable();
            $table->text('key_capabilities')->nullable();
            $table->text('key_achievements')->nullable();
            $table->text('collaborations')->nullable();
            $table->json('certificate_files')->nullable();

            // مرحله چهارم: نیازها و فرصت‌های همکاری
            $table->json('specialist_needs')->nullable();
            $table->boolean('no_current_need')->nullable();
            $table->text('need_description')->nullable();
            $table->string('brochure_file_id')->nullable();
            $table->json('image_file_ids')->nullable();

            // تأیید نهایی
            $table->boolean('profile_consent')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profile');
    }
};
