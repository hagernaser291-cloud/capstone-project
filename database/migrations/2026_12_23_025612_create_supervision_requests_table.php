<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supervision_requests', function (Blueprint $table) {

            $table->id();

            $table->foreignId('team_id')
                  ->constrained('teams')
                  ->restrictOnDelete();

            $table->foreignId('supervisor_id')
                  ->constrained('supervisors')
                  ->restrictOnDelete();

            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->restrictOnDelete();

            $table->timestamp('request_date')
                  ->useCurrent();

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
            ])->default('pending');

            $table->timestamp('response_date')
                  ->nullable();

            $table->timestamps();

            $table->index(['supervisor_id', 'status']);
        });

        // منع وجود أكثر من طلب معلق للمشروع نفسه

        DB::statement("
            CREATE UNIQUE INDEX supervision_requests_single_pending
            ON supervision_requests (project_id)
            WHERE status = 'pending'
        ");

        // منع وجود أكثر من طلب مقبول للمشروع نفسه

        DB::statement("
            CREATE UNIQUE INDEX supervision_requests_single_accepted
            ON supervision_requests (project_id)
            WHERE status = 'accepted'
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('supervision_requests');
    }
};