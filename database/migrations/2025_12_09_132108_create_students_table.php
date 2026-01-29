<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('photo')->nullable();
            $table->string('father_name', 150);
            $table->string('mother_name', 150);
            $table->string('id_number')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('registration_no', 50)->nullable();
            $table->string('gender', 10);
            $table->date('date_of_birth');
            $table->string('religion_id', 150)->nullable();
            $table->string('email', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('addmission_date');
            $table->timestamps();

           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
