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
        Schema::create('demands', function (Blueprint $table) {
            $table->id();
            $table->string("intituleD");
            $table->dateTime('dateDemande', $precision = 0);
            $table->dateTime('dateValidation', $precision = 0);
            $table->dateTime('dateLivraison', $precision = 0);
            $table->string('d_eta');
            $table->string('d_description');           
            $table->foreignId('student_id')->constrained('students');        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demands');
    }
};
