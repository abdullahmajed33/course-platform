<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('quiz_attempts', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the attempt to a quiz
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();

            // Link the attempt to a student
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();

            // Store the final score
            $table->decimal('score', 5, 2)->default(0);

            // Store the pass result
            $table->boolean('passed')->default(false)->index();

            // Store the attempt start date and time
            $table->dateTime('started_at');

            // Store the optional submission date and time
            $table->dateTime('submitted_at')->nullable();

            // Create created_at and updated_at
            $table->timestamps();
        });}

        public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }};