<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    // Create the quizzes table
    public function up(): void{
        Schema::create('quizzes', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the quiz to a course  if delete the primary record, automatically delete all records have releation with you
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();

            // Store and index the quiz title
            $table->string('title')->index();

            // Store the passing percentage         0to255
            $table->unsignedTinyInteger('passing_score')->default(60);

            // Create created_at and updated_at
            $table->timestamps();
        });}

    // Delete the quizzes table
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }};