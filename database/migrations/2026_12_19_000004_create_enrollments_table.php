<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();
            $table->timestamp('enrolled_at')->useCurrent();
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->timestamps();

            $table->unique(['student_id', 'course_id']);
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE enrollments ADD CONSTRAINT chk_enrollments_progress CHECK (progress_percentage >= 0 AND progress_percentage <= 100)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
