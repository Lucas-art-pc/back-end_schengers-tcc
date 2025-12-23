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

        Schema::create('tb_course', function (Blueprint $table) {
            $table->id('id_course');
            $table->uuid('public_id_course')->unique();
            $table->string('title_course');
            $table->text('description_course');
            $table->integer('duration_course');
            $table->string('image_course');
            $table->boolean('status_course');
            $table->boolean('is_premium_course');

            $table->foreignId('fk_id_teacher')->references('id_teacher')->on('tb_teacher_vacancy')->onDelete('cascade');
            $table->foreignId('fk_id_matter')->references('id_matter')->on('tb_matter')->onDelete('cascade');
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
