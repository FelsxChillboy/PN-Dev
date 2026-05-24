<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('email');
            $table->string('belt_level')->nullable()->after('position');
            $table->string('batch')->nullable()->after('belt_level');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['photo', 'belt_level', 'batch']);
        });
    }
};
