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
                $table->dateTime('createdS',$precision = 0);
                $table->dateTime('updatedS',$precision = 0);
                $table->foreignId('user_id')
                ->constrained('users');                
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
