<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_matrices', function (Blueprint $table) {
            $table->id();
            $table->string('grade');
            $table->integer('years');
            $table->decimal('basic_salary', 15, 2);
            $table->string('category')->nullable(); // dosen/tendik
            $table->timestamps();

            $table->unique(['grade', 'years']);
        });

        // Add foreign key constraint to users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('current_grade_id')
                ->references('id')
                ->on('salary_matrices')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['current_grade_id']);
        });
        Schema::dropIfExists('salary_matrices');
    }
};
