<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Remove the old instructor relationship
            $table->dropForeign([
                'instructor_id'
            ]);

            // Remove the old instructor column
            $table->dropColumn('instructor_id');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Restore the old instructor column
            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained('instructors')
                ->cascadeOnDelete();
        });
    }
};