<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Create the migration
return new class extends Migration{
    // Create the table
    public function up(): void{
        Schema::create('enrollments', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the enrollment to a student   if delete the primary record, automatically delete all records have releation with you 
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();   

            // Link the enrollment to a course
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();

            // Store the enrollment date
            $table->dateTime('enrolled_at')->index();

            // Store the optional completion date
            $table->dateTime('completed_at')->nullable();

            // Store the enrollment status
            $table->enum('status', ['active','completed','cancelled'])->default('active')->index();

            // Prevent duplicate enrollment
            $table->unique(['student_id','course_id']);

            // Create created_at and updated_at
            $table->timestamps();
        });
    }

    // Delete the table
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }};