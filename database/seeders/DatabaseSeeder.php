<?php

namespace Database\Seeders;

use App\Models\Plans;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('tb_plans')->insert([
            [
                 'id_plan' => 1,
                 'name_plan' => 'Plano Gratuito Schengers',
                 'slug_plan' => 'free',
                 'price_plan' => 0.00
            ],
            [
                'id_plan' => 2,
                'name_plan' => 'Plano Premium Schengers',
                'slug_plan' => 'premium',
                'price_plan' => 49.99
            ]
        ]);

        DB::table('users')->insert([
            [
                'public_id_user'  => Str::uuid(),
                'name'            => 'Lucas Medina',
                'email'           => 'lucassola008@gmail.com',
                'dateBirth_std'   => '2008-07-17',
                'telephone_std'   => '18997088349',
                'formation_std'   => 'fundamental_1',
                'password'        => Hash::make('password'),
                'role'            => 'ROLE_USER',
                'fk_id_plan'      => 1,
                'remember_token'  => Str::random(10),
            ],
            [
                'public_id_user'  => Str::uuid(),
                'name'            => 'Mateus Medina',
                'email'           => 'lmbosso2008@gmail.com',
                'dateBirth_std'   => '2006-03-22',
                'telephone_std'   => '11988776655',
                'formation_std'   => 'ensino_medio',
                'password'        => Hash::make('password'),
                'role'            => 'ROLE_USER',
                'fk_id_plan'      => 2,
                'remember_token'  => Str::random(10),
            ],
        ]);

        DB::table('tb_matter')->insert([
            [
                'name_matter' => 'Matemática',
                'description_matter' => 'Curso voltado ao ensino de matemática básica e avançada.'
            ],
            [
                'name_matter' => 'Português',
                'description_matter' => 'Língua portuguesa, gramática e interpretação de texto.'
            ],
            [
                'name_matter' => 'História',
                'description_matter' => 'História geral e do Brasil.'
            ],
            [
                'name_matter' => 'Geografia',
                'description_matter' => 'Geografia física, humana e econômica.'
            ],
            [
                'name_matter' => 'Física',
                'description_matter' => 'Fundamentos da física clássica.'
            ],
            [
                'name_matter' => 'Programação',
                'description_matter' => 'Lógica de programação e desenvolvimento web.'
            ],
        ]);

        DB::table('tb_teacherUser')->insert([
            [
                'name_teacherUser' => 'Carlos Silva',
                'email' => 'carlos.silva@schengers.com',
                'password' => Hash::make('password'),
                'role' => 'ROLE_TEACHER',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_teacherUser' => 'Ana Paula',
                'email' => 'ana.paula@schengers.com',
                'password' => Hash::make('password'),
                'role' => 'ROLE_TEACHER',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_teacherUser' => 'Roberto Lima',
                'email' => 'roberto.lima@schengers.com',
                'password' => Hash::make('password'),
                'role' => 'ROLE_TEACHER',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);


        DB::table('tb_vacancies')->insert([
            [
                'public_id_vac' => Str::uuid(),
                'title_vac' => 'Professor de Matemática',
                'description_vac' => 'Atuar com turmas do ensino fundamental.',
                'requirements_vac' => 'Licenciatura em Matemática.',
                'benefits_vac' => 'Plano premium e remuneração fixa.',
                'status_vac' => true,
                'fk_id_matter' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'public_id_vac' => Str::uuid(),
                'title_vac' => 'Professor de Português',
                'description_vac' => 'Ensino de gramática e redação.',
                'requirements_vac' => 'Formação em Letras.',
                'benefits_vac' => 'Horário flexível.',
                'status_vac' => true,
                'fk_id_matter' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'public_id_vac' => Str::uuid(),
                'title_vac' => 'Professor de Programação',
                'description_vac' => 'Aulas de lógica e web.',
                'requirements_vac' => 'Experiência com PHP e JS.',
                'benefits_vac' => 'Contrato vitalício.',
                'status_vac' => true,
                'fk_id_matter' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('tb_teacher_vacancy')->insert([
            [
                'public_id_teacher' => Str::uuid(),
                'name_teacher' => 'Carlos Silva',
                'email' => 'carlos.silva@schengers.com',
                'dateBirth_teacher' => '1985-04-10',
                'cpf_teacher' => '12345678901',
                'phone_teacher' => '11999990001',
                'formation_teacher' => 'Licenciatura em Matemática',
                'motivation_teacher' => 'Desejo contribuir com a educação.',
                'status_teacher' => 'aprovado',
                'fileDocPersonal_teacher' => 'docs/carlos_rg.pdf',
                'fileDocTeacher_teacher' => 'docs/carlos_diploma.pdf',
                'approved_at' => now(),
                'role' => 'ROLE_TEACHERAPPROVED',
                'fk_id_matter' => 1,
                'fk_id_vacancy' => 1,
                'fk_id_teacher_user' => 1,
            ],
            [
                'public_id_teacher' => Str::uuid(),
                'name_teacher' => 'Ana Paula',
                'email' => 'ana.paula@schengers.com',
                'dateBirth_teacher' => '1990-09-22',
                'cpf_teacher' => '98765432100',
                'phone_teacher' => '11999990002',
                'formation_teacher' => 'Letras',
                'motivation_teacher' => 'Ensinar com paixão.',
                'status_teacher' => 'pendente',
                'fileDocPersonal_teacher' => 'docs/ana_rg.pdf',
                'fileDocTeacher_teacher' => 'docs/ana_diploma.pdf',
                'approved_at' => null,
                'role' => 'ROLE_TEACHERAPPROVED',
                'fk_id_matter' => 2,
                'fk_id_vacancy' => 2,
                'fk_id_teacher_user' => 2,
            ],
            [
                'public_id_teacher' => Str::uuid(),
                'name_teacher' => 'Roberto Lima',
                'email' => 'roberto.lima@schengers.com',
                'dateBirth_teacher' => '1988-01-15',
                'cpf_teacher' => '45678912300',
                'phone_teacher' => '11999990003',
                'formation_teacher' => 'Análise e Desenvolvimento de Sistemas',
                'motivation_teacher' => 'Formar novos programadores.',
                'status_teacher' => 'aprovado',
                'fileDocPersonal_teacher' => 'docs/roberto_rg.pdf',
                'fileDocTeacher_teacher' => 'docs/roberto_diploma.pdf',
                'approved_at' => now(),
                'role' => 'ROLE_TEACHERAPPROVED',
                'fk_id_matter' => 6,
                'fk_id_vacancy' => 3,
                'fk_id_teacher_user' => 3,
            ],
        ]);

        DB::table('tb_course')->insert([
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Matemática Básica',
                'description_course' => 'Fundamentos da matemática para o ensino fundamental.',
                'duration_course'    => 40,
                'image_course'       => 'courses/matematica_basica.jpg',
                'status_course'      => true,
                'is_premium_course'  => false,
                'fk_id_teacher'      => 1,
                'fk_id_matter'       => 1,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Matemática Avançada',
                'description_course' => 'Conteúdos avançados de matemática.',
                'duration_course'    => 60,
                'image_course'       => 'courses/matematica_avancada.jpg',
                'status_course'      => true,
                'is_premium_course'  => true,
                'fk_id_teacher'      => 1,
                'fk_id_matter'       => 1,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Português – Gramática',
                'description_course' => 'Regras gramaticais e ortografia.',
                'duration_course'    => 35,
                'image_course'       => 'courses/portugues_gramatica.jpg',
                'status_course'      => true,
                'is_premium_course'  => false,
                'fk_id_teacher'      => 2,
                'fk_id_matter'       => 2,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Redação para Vestibular',
                'description_course' => 'Técnicas de escrita e argumentação.',
                'duration_course'    => 50,
                'image_course'       => 'courses/redacao_vestibular.jpg',
                'status_course'      => true,
                'is_premium_course'  => true,
                'fk_id_teacher'      => 2,
                'fk_id_matter'       => 2,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'História do Brasil',
                'description_course' => 'Principais períodos da história brasileira.',
                'duration_course'    => 30,
                'image_course'       => 'courses/historia_brasil.jpg',
                'status_course'      => true,
                'is_premium_course'  => false,
                'fk_id_teacher'      => 3,
                'fk_id_matter'       => 3,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Geografia Geral',
                'description_course' => 'Aspectos físicos e humanos do planeta.',
                'duration_course'    => 30,
                'image_course'       => 'courses/geografia_geral.jpg',
                'status_course'      => true,
                'is_premium_course'  => false,
                'fk_id_teacher'      => 3,
                'fk_id_matter'       => 4,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Física – Mecânica',
                'description_course' => 'Leis do movimento e forças.',
                'duration_course'    => 45,
                'image_course'       => 'courses/fisica_mecanica.jpg',
                'status_course'      => true,
                'is_premium_course'  => true,
                'fk_id_teacher'      => 1,
                'fk_id_matter'       => 5,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Introdução à Programação',
                'description_course' => 'Lógica de programação para iniciantes.',
                'duration_course'    => 50,
                'image_course'       => 'courses/intro_programacao.jpg',
                'status_course'      => true,
                'is_premium_course'  => false,
                'fk_id_teacher'      => 3,
                'fk_id_matter'       => 6,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'Programação Web com PHP',
                'description_course' => 'Desenvolvimento backend com PHP.',
                'duration_course'    => 70,
                'image_course'       => 'courses/php_web.jpg',
                'status_course'      => true,
                'is_premium_course'  => true,
                'fk_id_teacher'      => 3,
                'fk_id_matter'       => 6,
            ],
            [
                'public_id_course'   => Str::uuid(),
                'title_course'       => 'JavaScript para Web',
                'description_course' => 'Manipulação de DOM e lógica em JavaScript.',
                'duration_course'    => 65,
                'image_course'       => 'courses/javascript_web.jpg',
                'status_course'      => true,
                'is_premium_course'  => true,
                'fk_id_teacher'      => 3,
                'fk_id_matter'       => 6,
            ],
        ]);


    }
}
