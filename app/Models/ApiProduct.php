<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiProduct extends Model
{
    protected $table = 'product_tbl';

    protected $primaryKey = 'productid';

    public $timestamps = false;

    protected $fillable = [
        'cateid',
        'productname',
        'categoryname',
        'qty',
        'price',
        'discount',
        'userid',
    ];
}
