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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();         
            $table->string('codeM');
            $table->string('intituleM');
            $table->decimal('noteM', $precision = 2, $scale = 2);
            $table->string('mentionM');
            $table->string('resultat');
            $table->foreignId('student_id')->constrained('students');         
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
