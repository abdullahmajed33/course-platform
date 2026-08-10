<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    // Create the table
    public function up(): void{
        Schema::create('certificates', function (Blueprint $table) {
            // Create the primary key
            $table->id();

            // Link one certificate to one enrollment if delete the primary record, automatically delete all records have releation with you
            $table->foreignId('enrollment_id')->unique()->constrained('enrollments')->cascadeOnDelete();

            // Store a unique certificate number
            $table->string('certificate_number')->unique();

            // Store and index the issue date    اصدار الشهادة
            $table->dateTime('issued_at')->index();

            // Create created_at and updated_at
            $table->timestamps();
        });
    }

    // Delete the table
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }};