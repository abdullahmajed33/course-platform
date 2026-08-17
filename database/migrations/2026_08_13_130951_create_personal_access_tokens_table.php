<?php
//token for access api
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
    // Apply the migration
    public function up(): void{
        // Create the token table only if it does not exist
        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens',
                function (Blueprint $table) {
                    // Create the primary key
                    $table->id();

                    // Link the token to its owner
                    $table->morphs('tokenable');

                    // Store a descriptive token name
                    $table->text('name');

                    // Store a unique hashed token
                    $table->string('token', 64) //max size 64 characters
                        ->unique();

                    // Store the token permissions
                    $table->text('abilities')
                        ->nullable();

                    // Store the last usage time
                    $table->timestamp('last_used_at')
                        ->nullable();

                    // Store the optional expiration time
                    $table->timestamp('expires_at')
                        ->nullable();

                    // Create created_at and updated_at
                    $table->timestamps();
});}}

    // Reverse the migration
    public function down(): void{
        // Delete the token table if it exists
        Schema::dropIfExists(
            'personal_access_tokens'
);
}};