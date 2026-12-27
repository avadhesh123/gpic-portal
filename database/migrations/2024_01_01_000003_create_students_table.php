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
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('admission_no', 20)->unique();
            $table->string('name');
            $table->string('father_name');
            $table->string('mother_name')->nullable();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('dob');
            $table->string('phone', 15)->nullable();
            $table->string('guardian_phone', 15);
            $table->text('address')->nullable();
            $table->foreignId('class_id')->constrained();
            $table->foreignId('section_id')->constrained();
            $table->foreignId('academic_session_id')->constrained();
            $table->date('admission_date');
            $table->string('photo')->nullable();
            $table->string('aadhar', 12)->nullable();
            $table->enum('status', ['active', 'inactive', 'left', 'passed'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
