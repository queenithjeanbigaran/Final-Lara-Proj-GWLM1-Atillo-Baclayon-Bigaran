<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('title', 180)->index();
            $table->string('author', 150)->index();
            $table->foreignId('book_category_id')->constrained('book_categories')->restrictOnDelete();
            $table->unsignedInteger('total_copies')->default(1);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};
