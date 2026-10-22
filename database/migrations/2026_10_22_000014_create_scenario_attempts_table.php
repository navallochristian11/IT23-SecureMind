<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenario_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scenario_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scenario_option_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_safe');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenario_attempts');
    }
};
