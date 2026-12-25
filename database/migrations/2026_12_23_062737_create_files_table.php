
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {

            $table->id();

            $table->string('name', 255);

            $table->string('path', 255);

            $table->string('type', 100);

            $table->timestamp('uploaded_at')->useCurrent();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->restrictOnDelete();

            $table->enum('review_status', [
                'pending',
                'approved',
                'revision_required',
            ])->default('pending');

            $table->text('supervisor_note')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
