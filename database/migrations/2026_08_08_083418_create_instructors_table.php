<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('instructors', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Store and index the instructor name
            $table->string('full_name')->index();

            // Store a unique email
            $table->string('email')->unique();

            // Store the monthly salary
            $table->decimal('monthly_salary', 10, 2);

            // Create created_at and updated_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};