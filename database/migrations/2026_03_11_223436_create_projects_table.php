<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 225);
            $table->string('cover_picture', 1000)->nullable();
            $table->mediumText('description')->nullable();
            $table->string('amount', 100)->nullable();
            $table->string('location', 225)->nullable();
            $table->string('manager', 225)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
