<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('position_applicants', function (Blueprint $table) {
            $table->id();

            $table->string('candidate_name');
            $table->string('email')->index();

            $table->foreignId('position_id')
                ->constrained('positions')
                ->cascadeOnDelete();
                   $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('resume_file')->nullable();
            $table->string('portfolio_link')->nullable();
            $table->longText('cover_letter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('position_applicants');
    }
};
