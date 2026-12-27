<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReplenishmentLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'current_stock',
        'min_stock',
        'suggested_qty',
        'status',
        'created_at',
    ];

    public $timestamps = false;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}