<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Image-based questions and scenarios (mock screenshots), plus two new scenario display types:
// "call" (phone-call transcript / vishing) and "webpage" (browser window with an address bar).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('explanation');
            $table->string('image_alt', 255)->nullable()->after('image_path');
        });

        Schema::table('scenarios', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('setup_content');
            $table->string('image_alt', 255)->nullable()->after('image_path');
        });

        // enum('email','message','situation') -> string, so new display types can be added.
        Schema::table('scenarios', function (Blueprint $table) {
            $table->string('scenario_type', 20)->change();
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'image_alt']);
        });

        Schema::table('scenarios', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'image_alt']);
        });
    }
};
