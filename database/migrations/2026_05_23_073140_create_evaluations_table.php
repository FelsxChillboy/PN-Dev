<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('peserta_nama');
            $table->string('peserta_email');
            $table->integer('rate_panitia')->nullable();
            $table->text('feedback_panitia')->nullable();
            $table->integer('rate_pos1')->nullable();
            $table->text('feedback_pos1')->nullable();
            $table->integer('rate_pos2')->nullable();
            $table->text('feedback_pos2')->nullable();
            $table->integer('rate_pos3')->nullable();
            $table->text('feedback_pos3')->nullable();
            $table->integer('rate_pos4')->nullable();
            $table->text('feedback_pos4')->nullable();
            $table->integer('rate_pos5')->nullable();
            $table->text('feedback_pos5')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
