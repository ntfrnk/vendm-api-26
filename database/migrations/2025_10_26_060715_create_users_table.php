<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password'); // hash
            $table->tinyInteger('status')
                  ->default(1)
                  ->comment('0=banned,1=active,2=pending,3=suspended');

            // Nuevo campo: relación con roles
            $table->foreignId('role_id')
                  ->nullable()
                  ->constrained('roles')
                  ->nullOnDelete();

            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken(); // opcional con JWT, útil para “recordarme” en UI
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};
