<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'name',
        'code_name',
        'description',
        'slug',
        'thumbnail',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
}
