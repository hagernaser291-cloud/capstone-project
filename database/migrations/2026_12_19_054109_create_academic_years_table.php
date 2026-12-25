<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        DB::statement('
            CREATE UNIQUE INDEX academic_years_single_active
            ON academic_years (is_active)
            WHERE is_active = true
        ');

        DB::statement('
            ALTER TABLE academic_years
            ADD CONSTRAINT academic_years_valid_dates
            CHECK (end_date > start_date)
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};