<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_slides', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle')->nullable();
            $table->string('title');
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('book_slides')->insert([
            [
                'subtitle' => 'SEASONAL PICKS',
                'title' => 'Get All The Good Stuff',
                'button_label' => 'DISCOVER MORE',
                'button_url' => '/book',
                'image_path' => 'assets/book/images/demos/demo-11/slider/slide-1.jpg',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'subtitle' => 'FEATURED BOOKS',
                'title' => 'Find Your Next Great Read',
                'button_label' => 'SHOP NOW',
                'button_url' => '/book',
                'image_path' => 'assets/book/images/demos/demo-11/slider/slide-2.jpg',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('book_slides');
    }
};
