<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('questions', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the question to a quiz  if delete the primary record, automatically delete all records have releation with you
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();

            // Store the question text
            $table->text('question_text');

            // Store the question points
            $table->unsignedInteger('points')->default(1);

            // Create created_at and updated_at
            $table->timestamps();
        });}

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};