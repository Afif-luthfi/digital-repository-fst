<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('study_program_id')->constrained('study_programs')->restrictOnDelete();
            $table->string('title');
            $table->string('author');
            $table->unsignedInteger('publication_year');
            $table->text('abstract');
            $table->string('keywords')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('original_filename');
            $table->unsignedBigInteger('download_count')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();

            $table->index('title');
            $table->index('author');
            $table->index('publication_year');
            $table->index('category_id');
            $table->index('study_program_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
