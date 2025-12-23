<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
    CREATE VIEW vw_student_subject_performance AS
    SELECT
        sa.fk_id_student            AS fk_id_student,
        m.id_matter                AS id_matter,
        m.name_matter              AS name_matter,
        COUNT(sa.id_student_answer) AS total_answers,
        SUM(CASE WHEN a.correct_alternative = true THEN 1 ELSE 0 END) AS correct_answers,
        SUM(CASE WHEN a.correct_alternative = false THEN 1 ELSE 0 END) AS wrong_answers
    FROM tb_student_answer sa
    INNER JOIN tb_alternative a
        ON a.id_alternative = sa.fk_id_alternative
    INNER JOIN tb_activity act
        ON act.id_activity = sa.fk_id_activity
    INNER JOIN tb_course c
        ON c.id_course = act.fk_id_course
    INNER JOIN tb_matter m
        ON m.id_matter = c.fk_id_matter
    GROUP BY
        sa.fk_id_student,
        m.id_matter,
        m.name_matter
");

    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_student_subject_performance");
    }
};


