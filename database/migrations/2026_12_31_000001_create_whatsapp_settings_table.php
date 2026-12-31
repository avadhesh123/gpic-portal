<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id')->unique();
            $table->boolean('enabled')->default(false);
            $table->string('phone_number_id')->nullable();
            $table->text('access_token')->nullable();
            $table->string('business_phone')->nullable()->comment('Display phone for wa.me fallback');
            $table->timestamps();

            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
        });

        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->string('type')->comment('fee_reminder, attendance, notice, result');
            $table->string('recipient_phone');
            $table->string('recipient_name')->nullable();
            $table->string('method')->comment('api or wame');
            $table->string('status')->default('sent')->comment('sent, failed, delivered, read');
            $table->string('wa_message_id')->nullable();
            $table->text('message_body')->nullable();
            $table->timestamps();

            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->index(['school_id', 'type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('whatsapp_settings');
    }
};
