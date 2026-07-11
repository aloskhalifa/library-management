<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->string('book_id')->primary();
            $table->string('author_id');
            $table->string('title');
            $table->string('isbn')->unique();
            $table->year('publication_year');
            $table->unsignedBigInteger('status_id')->default(4);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('status_id')->references('status_id')->on('preset_statuses')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('author_id')->references('author_id')->on('authors')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
