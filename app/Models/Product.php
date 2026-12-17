<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'producttbl';

    protected $primaryKey = 'proid';

    protected $fillable = [
        'cateid',
        'proname',
        'author',
        'isbn',
        'description',
        'qty',
        'price',
        'img1',
        'img2',
        'img3',
        'img4',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'cateid', 'cateid');
    }
}
