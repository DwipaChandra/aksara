<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reading_histories')) {
            Schema::create('reading_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('book_id')->constrained('books')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('last_chapter_id')->constrained('chapters')->cascadeOnDelete()->cascadeOnUpdate();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

                $table->unique(['user_id', 'book_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
