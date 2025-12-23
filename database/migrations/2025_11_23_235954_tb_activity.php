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
        Schema::create('tb_activity', function (Blueprint $table) {
            $table->id('id_activity');
            $table->uuid('public_id_activity')->unique();
            $table->string('title_activity');
            $table->text('description_activity');
            $table->text('question_activity');
            $table->boolean('status_activity');

            // FK para curso — CASCADE ao excluir curso
            $table->foreignId('fk_id_course')
                ->references('id_course')
                ->on('tb_course')
                ->onDelete('cascade');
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
