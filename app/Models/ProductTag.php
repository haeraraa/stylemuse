<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTag extends Model
{
    protected $table = 'product_tags';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'attribute_type',
        'attribute_value',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
