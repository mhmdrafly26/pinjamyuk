<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_code',
        'name',
        'category_id',
        'sub_category_id',
        'brand',
        'model',
        'serial_number',
        'imei',
        'condition',
        'status',
        'accessories_included',
        'specification',
        'photo',
        'condition_notes',
        'item_value',
        'value_tier',
        'daily_fine_rate',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function photos()
    {
        return $this->hasMany(ItemPhoto::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}