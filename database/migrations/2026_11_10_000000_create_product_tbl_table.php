<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_tbl', function (Blueprint $table) {
            $table->bigIncrements('productid');
            $table->unsignedInteger('cateid');
            $table->string('productname', 200);
            $table->unsignedInteger('qty');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->foreignId('userid');
            $table->timestamp('created_at')->useCurrent();

            $table->index('cateid');
            $table->index('userid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_tbl');
    }
};
