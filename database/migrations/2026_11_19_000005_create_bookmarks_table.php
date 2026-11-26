<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bookmarks')) {
            Schema::create('bookmarks', function (Blueprint $table) {
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('book_id')->constrained('books')->cascadeOnDelete()->cascadeOnUpdate();
                $table->timestamp('created_at')->useCurrent();

                $table->primary(['user_id', 'book_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
