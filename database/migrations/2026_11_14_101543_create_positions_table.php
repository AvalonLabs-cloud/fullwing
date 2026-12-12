
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');

            $table->longText('description');
            $table->json('requirements')->nullable();
            $table->json('responsibilities')->nullable();

            $table->string('location')->nullable();
            $table->enum('category', config('supportedJobCategories'))->default('software development & engineering');

            $table->enum('employment_type', [
                'full_time',
                'part_time',
                'contract',
                'internship',
                'temporary',
            ]);

            $table->enum('workplace_type', [
                'onsite',
                'remote',
                'hybrid',
            ])->default('onsite');

            $table->enum('experience_level', [
                'entry',
                'intermediate',
                'senior',
                'lead',
                'executive',
            ])->default('entry');

            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();

            $table->string('salary_currency', 3)->default('NGN');

            $table->string('status')->default('published');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['employment_type', 'workplace_type']);
            $table->index('experience_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
