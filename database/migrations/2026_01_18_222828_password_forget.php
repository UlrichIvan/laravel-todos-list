<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('password_forgets', function (Blueprint $table) {
            $table->id();
            $table->string(column: "email")->unique();
            $table->foreignId(column: "user_id")->unique()->constrained("users")->onDelete("cascade");
            $table->string(column: "code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_forgets');
    }
};
