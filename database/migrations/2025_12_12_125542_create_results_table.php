<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();

           
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subject_id');

            
            $table->unsignedInteger('marks')->nullable()->comment('0-100');

           
            $table->unsignedInteger('percentage')->nullable()->comment('0-100%');
            $table->string('status')->nullable()->comment('Pass / Fail');

            $table->unsignedBigInteger('exam_id');
            $table->string('grade')->nullable();
            $table->decimal('gpa', 3, 2)->nullable();

            $table->timestamps();

            
            $table->foreign('student_id')
                ->references('id')->on('students')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('subject_id')
                ->references('id')->on('subjects')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('exam_id')
                ->references('id')->on('exams')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('results');
    }
};
