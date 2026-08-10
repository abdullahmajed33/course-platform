<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('choices', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the choice to a question
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();

            // Store the choice text
            $table->string('choice_text');

            // Mark the correct choice
            $table->boolean('is_correct')->default(false)->index();

            // Create created_at and updated_at
            $table->timestamps();
        });}

    public function down(): void
    {
        Schema::dropIfExists('choices');
    }};