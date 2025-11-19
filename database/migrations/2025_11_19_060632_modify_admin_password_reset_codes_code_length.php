<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('admin_password_reset_codes', function (Blueprint $table) {
            $table->string('code', 255)->change(); // Augmenter la longueur
        });
    }

    public function down()
    {
        Schema::table('admin_password_reset_codes', function (Blueprint $table) {
            $table->string('code', 6)->change(); // Revenir à 6 caractères
        });
    }
};