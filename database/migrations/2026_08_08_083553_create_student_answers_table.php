<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('student_answers', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the answer to a quiz attempt
            $table->foreignId('quiz_attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();

            // Link the answer to a question
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();

            // Link the answer to the selected choice
            $table->foreignId('choice_id')->constrained('choices')->cascadeOnDelete();

            // Store whether the answer is correct
            $table->boolean('is_correct')->default(false);

            // Allow one answer per question in an attempt
            $table->unique(['quiz_attempt_id','question_id']);

            // Create created_at and updated_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_answers');
    }};