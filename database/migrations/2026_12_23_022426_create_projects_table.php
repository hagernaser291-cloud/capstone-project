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

            $table->string('title', 255);

            $table->text('description');

            $table->string('status', 50)
                  ->default('pending_idea_review');

            $table->foreignId('team_id')
                  ->unique()
                  ->constrained('teams')
                  ->restrictOnDelete();

            $table->foreignId('supervisor_id')
                  ->nullable()
                  ->constrained('supervisors')
                  ->restrictOnDelete();

            $table->foreignId('coordinator_id')
                  ->constrained('coordinators')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};