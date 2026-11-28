<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Issued certificates with a random, unguessable verification code (checked on the public /verify page).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10); // topic | program
            $table->foreignId('topic_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('exam_attempt_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 20)->unique();
            $table->unsignedTinyInteger('score');
            $table->timestamp('issued_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'type', 'topic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
