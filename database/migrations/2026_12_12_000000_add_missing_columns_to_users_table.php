<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Databases that first ran the stock Laravel users migration are missing
     * these columns, so add each one only if it does not exist yet.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false);
            }

            if (! Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number')->unique()->nullable();
            }

            if (! Schema::hasColumn('users', 'registration_completed')) {
                $table->boolean('registration_completed')->default(false);
            }
        });
    }

    public function down(): void
    {
        // Intentionally empty: these columns belong to the original users migration.
    }
};
