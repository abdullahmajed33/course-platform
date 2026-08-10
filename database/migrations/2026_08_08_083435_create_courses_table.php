<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('courses', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link the course to an instructor
            $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();

            // Store and index the course title
            $table->string('title')->index();

            // Store an optional description
            $table->text('description')->nullable();

            // Store the course price
            $table->decimal('price', 10, 2);

          // Store and index the course level
            $table->enum('level', ['beginner','intermediate','advanced'])->index();

            // Create created_at and updated_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};