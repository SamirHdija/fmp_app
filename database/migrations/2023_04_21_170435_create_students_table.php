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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
                $table->integer('apogee'); 
                $table->string('cne');
                $table->string('niveau'); 
                $table->string('prenom');
                $table->string('nom');
                $table->string('genre');
                $table->date('datenaissance');
                $table->string('email_perso');
                $table->string('email_academic');            
                $table->string('address');
                $table->integer('telephone');
                $table->string('password');
                $table->dateTime('date_debut');
                $table->dateTime('date_fin');  
                $table->string('description');                           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
