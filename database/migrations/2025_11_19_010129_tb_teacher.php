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

        Schema::create('tb_teacherUser', function (Blueprint $table) {
            $table->id('id_teacherUser');
            $table->string('name_teacherUser');
            $table->string('email')->unique();
            $table->string('password');
            $table->char('role', 12)->nullable(true)->default('ROLE_TEACHER');
            $table->timestamps();
            $table->rememberToken()->nullable();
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
