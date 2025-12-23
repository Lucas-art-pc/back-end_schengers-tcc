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
        Schema::create('tb_teacher_vacancy', function (Blueprint $table) {
            $table->id('id_teacher');
            $table->uuid('public_id_teacher')->unique();
            $table->string('name_teacher');
            $table->string('email');
            $table->date('dateBirth_teacher');
            $table->string('cpf_teacher');
            $table->string('phone_teacher');
            $table->string('formation_teacher');
            $table->text('motivation_teacher');
            $table->enum('status_teacher', ['pendente', 'invalido', 'aprovado'])->default('pendente');
            $table->string('fileDocPersonal_teacher');
            $table->string('fileDocTeacher_teacher');
            $table->datetime('approved_at')->nullable();
            $table->char('role', 20)->nullable(true)->default('ROLE_TEACHERAPPROVED');

            // FKs
            $table->foreignId('fk_id_matter')
                ->constrained('tb_matter', 'id_matter')->cascadeOnDelete();

            $table->foreignId('fk_id_vacancy')
                ->constrained('tb_vacancies', 'id_vac')->cascadeOnDelete();

            $table->foreignId('fk_id_teacher_user')
                ->constrained('tb_teacherUser', 'id_teacherUser')->cascadeOnDelete();

            $table->unique(['fk_id_teacher_user', 'fk_id_vacancy']);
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
