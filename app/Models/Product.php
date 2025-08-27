<?php
namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'products';

    protected $fillable = [
        'name','sku','category_id','stock','price','price_special','cost_price',
        'variants','type','status','images','created_at','updated_at'
    ];

    protected $casts = [
        'variants' => 'array',
        'images' => 'array',
        'status' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', '_id');
    }

    // optional: generate SKU
    public static function boot()
    {
        parent::boot();
        static::creating(function($model){
            if (empty($model->sku)) {
                $model->sku = 'SKU-' . strtoupper(Str::random(6));
            }
        });
    }
}
