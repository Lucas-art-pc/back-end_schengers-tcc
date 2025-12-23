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

        Schema::create('tb_class', function (Blueprint $table) {
            $table->id('id_class');
            $table->uuid('public_id_class')->unique();
            $table->string('title_class');
            $table->string('file_class');
            $table->integer('duration_class');
            $table->text('description_class');
            $table->boolean('status_class');

            $table->foreignId('fk_id_course')->references('id_course')->on('tb_course')->onDelete('cascade');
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
