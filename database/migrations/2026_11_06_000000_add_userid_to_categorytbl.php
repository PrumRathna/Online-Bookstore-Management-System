<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categorytbl') && ! Schema::hasColumn('categorytbl', 'userid')) {
            Schema::table('categorytbl', function (Blueprint $table) {
                $table->foreignId('userid')->nullable()->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categorytbl') && Schema::hasColumn('categorytbl', 'userid')) {
            Schema::table('categorytbl', function (Blueprint $table) {
                $table->dropConstrainedForeignId('userid');
            });
        }
    }
};
