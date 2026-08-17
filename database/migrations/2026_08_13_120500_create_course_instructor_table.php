<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    // Run the database changes
    public function up(): void{
        // Create the pivot table only if it does not already exist
        if (!Schema::hasTable('course_instructor')) {
            Schema::create('course_instructor',
                function (Blueprint $table) {
                    // Link each pivot record to a course
                    $table->foreignId('course_id')
                        ->constrained('courses')
                        ->cascadeOnDelete();

                    // Link each pivot record to an instructor
                    $table->foreignId('instructor_id')
                        ->constrained('instructors')
                        ->cascadeOnDelete();

                    // Prevent assigning the same instructor
                    // to the same course more than once
                    $table->primary([
                        'course_id',
                        'instructor_id'
                    ]);});}
        // Copy the old course-instructor relationships
        // only while the old instructor_id column exists
        if (Schema::hasColumn('courses', 'instructor_id')) {
            DB::table('courses')
                // Get only the course and instructor IDs
                ->select(['id','instructor_id'])

                // Ignore courses without an instructor
                ->whereNotNull('instructor_id')

                // Order records for chunkById
                ->orderBy('id')

                // Process 100 courses at a time
                ->chunkById(100,function ($courses) {
                        // Prepare pivot table rows
                        $rows = [];

                        foreach ($courses as $course) {
                            $rows[] = [
                                'course_id' => $course->id,
                                'instructor_id' =>
                                    $course->instructor_id
                            ];
                        }

                        // Insert the prepared relationships
                        // and ignore existing duplicate rows
                        if (!empty($rows)) {
                            DB::table('course_instructor')
                                ->insertOrIgnore($rows);
                        }
                    }
                );
        }
    }

    // Reverse the database changes
    public function down(): void
    {
        // Delete the pivot table if it exists
        Schema::dropIfExists('course_instructor');
    }
};