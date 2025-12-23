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
        //
        Schema::create('rel_student_course', function (Blueprint $table) {
            $table->id('id_relation');
            $table->foreignId('fk_id_student')->constrained('users')->references('id')->onDelete('cascade');
            $table->foreignId('fk_id_course')->constrained('tb_course')->references('id_course')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
