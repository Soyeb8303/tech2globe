<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('profile_id')->constrained()->onDelete('cascade');

            $table->string('certificate_name');
            $table->string('institute_name');
            $table->year('completion_year');

            $table->string('certificate_file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};