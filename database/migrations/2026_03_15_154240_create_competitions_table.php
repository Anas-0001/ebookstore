<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['Essay Writing', 'Story Writing']);
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->string('prize')->nullable();
            $table->string('topic')->nullable();         // Essay topic
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('time_limit_hours')->default(3); // Essay timer (3 hrs)
            $table->enum('status', ['Upcoming', 'Active', 'Closed'])->default('Upcoming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};