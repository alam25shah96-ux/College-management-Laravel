<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_name', 150);
            $table->string('subject_code', 50);
            $table->unsignedBigInteger('department_id')->nullable();  
            $table->timestamps();
            
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('subjects');
    }
};
