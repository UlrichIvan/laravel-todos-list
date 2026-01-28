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
        Schema::table('todos', function (Blueprint $table) {
            $table->string(column: "title", length: 255)->nullable(value: false);
            $table->text(column: "content")->nullable();
            $table->boolean(column: "done")->default(value: false);
            $table->timestamp(column: "expired_at")->nullable(true);
            $table->timestamp(column: "deleted_at")->nullable(true);
            $table->foreignId("user_id")->constrained("users")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
