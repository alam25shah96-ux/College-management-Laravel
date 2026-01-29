<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('teachers', function (Blueprint $table) {
        $table->id();
        $table->string('name', 150);
        $table->string('photo')->nullable();
        $table->string('qualification')->nullable();
        $table->string('designation')->nullable();
        $table->unsignedBigInteger('department_id')->nullable();
        $table->unsignedBigInteger('subject_id')->nullable();
        $table->decimal('salary', 10, 2)->default(0);
        $table->string('email', 150)->nullable()->unique();
        $table->string('phone', 20)->nullable();
        $table->string('gender', 20)->nullable();
        $table->date('joining_date')->nullable();
        $table->timestamps();

        
        
        $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('set null');
    });
}

public function down(): void
{
    Schema::dropIfExists('teachers');
}

};

