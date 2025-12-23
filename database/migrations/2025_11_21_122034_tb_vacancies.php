<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        //
        public function up(): void
    {
        Schema::create('tb_vacancies', function (Blueprint $table) {
            $table->id('id_vac');
            $table->uuid('public_id_vac')->unique();

            $table->string('title_vac');
            $table->text('description_vac');
            $table->text('requirements_vac');
            $table->text('benefits_vac');
            $table->boolean('status_vac');

            // FK correta
            $table->foreignId('fk_id_matter')
                ->constrained('tb_matter')
                ->references('id_matter')
                ->onDelete('cascade');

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
