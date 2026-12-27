<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'product_code',
        'product_name',
        'unit',
        'minimum_stock',
        'safety_stock',
        'lead_time',
        'avg_daily_sales',
        'selling_price',
        'purchase_price',
        'current_stock',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class);
    }

    public function replenishmentLogs()
    {
        return $this->hasMany(ReplenishmentLog::class);
    }
}