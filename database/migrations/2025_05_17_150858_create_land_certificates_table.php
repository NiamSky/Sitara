<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('land_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('no_tanah')->unique(); 
            $table->foreignId('person_id')->constrained('persons')->onDelete('cascade');
            $table->string('class'); 
            $table->string('pdf_path'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('land_certificates');
    }
};