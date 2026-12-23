
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('specialist_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->dateTime('scheduled_at');

            $table->text('company_message')->nullable();

            $table->timestamps();

            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_requests');
    }
};
