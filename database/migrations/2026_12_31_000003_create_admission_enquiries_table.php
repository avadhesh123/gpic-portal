<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_enquiries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->string('student_name');
            $table->string('guardian_name');
            $table->string('phone');
            $table->string('class_seeking');
            $table->text('message')->nullable();
            $table->string('status')->default('new')->comment('new, contacted, enrolled, closed');
            $table->timestamps();

            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_enquiries');
    }
};
