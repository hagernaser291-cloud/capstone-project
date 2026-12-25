
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {

            $table->id();

            $table->string('name', 100);

            $table->text('description');

            $table->date('start_date')->nullable();

            $table->enum('status', [
                'not_started',
                'in_progress',
                'completed',
            ])->default('not_started');

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['project_id', 'name']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
