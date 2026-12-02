<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finished_works', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('finished_on')->nullable();
            $table->string('effort');
            $table->boolean('proud')->default(false);
            $table->text('lesson')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finished_works');
    }
};
