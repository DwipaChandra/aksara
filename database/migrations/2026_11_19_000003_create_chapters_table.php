<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('chapters')) {
            Schema::create('chapters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('book_id')->constrained('books')->cascadeOnDelete()->cascadeOnUpdate();
                $table->unsignedInteger('chapter_number');
                $table->string('title', 150);
                $table->longText('content');
                $table->enum('status', ['draft', 'published'])->default('published');
                $table->timestamps();

                $table->unique(['book_id', 'chapter_number']);
                $table->index(['book_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
