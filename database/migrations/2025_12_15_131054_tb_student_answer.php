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

        Schema::create('tb_student_answer', function (Blueprint $table) {
            $table->id('id_student_answer');

            $table->foreignId('fk_id_student')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreignId('fk_id_activity')
                ->references('id_activity')
                ->on('tb_activity')
                ->onDelete('cascade');

            $table->foreignId('fk_id_alternative')
                ->references('id_alternative')
                ->on('tb_alternative')
                ->onDelete('cascade');

            $table->timestamp('answered_at')->useCurrent();

            $table->unique(['fk_id_student', 'fk_id_activity']);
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
