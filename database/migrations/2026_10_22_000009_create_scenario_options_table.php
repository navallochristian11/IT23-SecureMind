<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenario_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->constrained()->cascadeOnDelete();
            $table->string('option_text');
            $table->boolean('is_safe')->default(false);
            $table->text('feedback'); // why this choice is safe or unsafe
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenario_options');
    }
};
