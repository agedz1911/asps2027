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
        Schema::create('pivot_faculty_category', function (Blueprint $table) {
            $table->foreignId('faculty_id')->constrained('faculties');
            $table->foreignId('category_faculty_id')->constrained('category_faculties');
            $table->primary(['faculty_id', 'category_faculty_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivot_faculty_category');
    }
};
