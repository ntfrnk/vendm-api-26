<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void {
        Schema::create('jwt_refresh_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('token_id', 191)->unique(); // jti o UUID del refresh
            $table->string('token_hash', 255); // hash del refresh token
            $table->string('user_agent')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['user_id']);
            $table->index(['expires_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('jwt_refresh_tokens');
    }
};
