<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('academy_progress') && !Schema::hasColumn('academy_progress', 'quiz_attempts')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                $table->json('quiz_attempts')->nullable()->after('skor_quiz');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('academy_progress') && Schema::hasColumn('academy_progress', 'quiz_attempts')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                $table->dropColumn('quiz_attempts');
            });
        }
    }
};
