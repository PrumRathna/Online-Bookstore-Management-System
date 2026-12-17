<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookSlide extends Model
{
    protected $fillable = [
        'subtitle',
        'title',
        'button_label',
        'button_url',
        'image_path',
        'sort_order',
    ];
}
