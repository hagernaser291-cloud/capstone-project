
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_invitations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('team_id')
                ->constrained('teams')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
            ])->default('pending');

            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'status']);
        });

        DB::statement("
            CREATE UNIQUE INDEX team_invitations_unique_pending
            ON team_invitations (team_id, student_id)
            WHERE status = 'pending'
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('team_invitations');
    }
};
