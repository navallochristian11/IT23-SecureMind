<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Phishing inbox simulation: a mock mailbox where learners flag each email as phishing or legitimate.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inbox_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete(); // topic recommended if this email is missed
            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('reply_to')->nullable();
            $table->string('subject');
            $table->string('received_label', 40);  // e.g. "8:12 AM", "Yesterday"
            $table->longText('body');               // sanitized HTML - links are never clickable
            $table->string('attachment_name')->nullable();
            $table->boolean('is_phishing');
            $table->text('explanation');            // the red flags, or why it is legitimate
            $table->unsignedInteger('order')->default(1);
            $table->timestamps();
        });

        Schema::create('inbox_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score');            // 0-100
            $table->unsignedSmallInteger('correct_count');
            $table->unsignedSmallInteger('total');
            $table->unsignedSmallInteger('missed_phishing'); // phishing emails marked as legitimate
            $table->boolean('passed');
            $table->timestamps();
        });

        Schema::create('inbox_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inbox_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inbox_email_id')->constrained()->cascadeOnDelete();
            $table->boolean('marked_phishing');
            $table->boolean('is_correct');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inbox_attempt_answers');
        Schema::dropIfExists('inbox_attempts');
        Schema::dropIfExists('inbox_emails');
    }
};
