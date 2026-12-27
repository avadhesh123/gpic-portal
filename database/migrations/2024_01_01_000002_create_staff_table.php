<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_id', 20)->unique();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('gender', 10); // male, female, other
            $table->date('dob')->nullable();
            $table->string('phone', 15);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('qualification')->nullable();
            $table->string('designation', 20)->default('teacher'); // principal, teacher, clerk, accountant, peon, other
            $table->date('joining_date');
            $table->decimal('salary', 10, 2)->default(0);
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
