<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the pivot table if it does not exist
        if (!Schema::hasTable('course_instructor')) {
            Schema::create('course_instructor', function (Blueprint $table) {
                // Link to the course
                $table->foreignId('course_id')
                    ->constrained('courses')
                    ->cascadeOnDelete();

                // Link to the instructor
                $table->foreignId('instructor_id')
                    ->constrained('instructors')
                    ->cascadeOnDelete();

                // Prevent duplicate assignments
                $table->primary([
                    'course_id',
                    'instructor_id'
                ]);
            });
        }

        // Copy old instructor assignments
        DB::table('courses')
            ->select('id', 'instructor_id')
            ->whereNotNull('instructor_id')
            ->orderBy('id')
            ->chunkById(100, function ($courses) {
                $rows = [];

                foreach ($courses as $course) {
                    $rows[] = [
                        'course_id' => $course->id,
                        'instructor_id' => $course->instructor_id
                    ];
                }

                if (!empty($rows)) {
                    DB::table('course_instructor')
                        ->insertOrIgnore($rows);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instructor');
    }
};