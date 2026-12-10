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
        if (!Schema::hasTable('saved_books')) {
            Schema::create('saved_books', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                $table->string('notes')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'book_id']);
            });
        }

        if (!Schema::hasTable('reading_histories')) {
            Schema::create('reading_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('book_id')->constrained()->cascadeOnDelete();
                $table->timestamp('last_read_at')->useCurrent();
                $table->unsignedInteger('read_count')->default(1);
                $table->string('status', 30)->default('reading'); // 'reading', 'completed'
                $table->timestamps();

                $table->unique(['user_id', 'book_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
        Schema::dropIfExists('saved_books');
    }
};
