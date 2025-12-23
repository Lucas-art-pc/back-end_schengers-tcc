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

        Schema::create('tb_admin', function (Blueprint $table) {
            $table->id('id_admin');
            $table->string('name_admin');
            $table->string('email')->unique();
            $table->char('role', 10)->nullable(true)->default('ROLE_ADMIN');
            $table->string('password');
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
