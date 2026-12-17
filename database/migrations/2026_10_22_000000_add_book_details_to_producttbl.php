<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('producttbl')) {
            return;
        }

        Schema::table('producttbl', function (Blueprint $table) {
            $table->string('author')->nullable();
            $table->string('isbn', 32)->nullable();
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('producttbl')) {
            return;
        }

        Schema::table('producttbl', function (Blueprint $table) {
            $table->dropColumn(['author', 'isbn', 'description']);
        });
    }
};
