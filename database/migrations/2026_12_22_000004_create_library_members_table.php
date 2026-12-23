<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('library_members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code', 40)->unique();
            $table->string('full_name', 150)->index();
            $table->string('email')->unique();
            $table->string('contact_number', 30)->nullable();
            $table->foreignId('member_type_id')->constrained('member_types')->restrictOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('library_members'); }
};
