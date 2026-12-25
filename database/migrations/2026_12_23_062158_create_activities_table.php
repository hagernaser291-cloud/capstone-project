
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {

            $table->id();

            $table->string('name', 150);

            $table->text('description');

            $table->date('activity_date')->nullable();

            $table->enum('status', [
                'not_started',
                'in_progress',
                'pending_review',
                'revision_required',
                'approved',
            ])->default('not_started');

            $table->foreignId('stage_id')
                ->constrained('stages')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->nullable()
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('supervisor_id')
                ->constrained('supervisors')
                ->restrictOnDelete();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
