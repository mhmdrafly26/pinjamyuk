<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_code',
        'booking_id',
        'item_id',
        'user_id',
        'handover_date',
        'due_date',
        'initial_condition_notes',
        'iphone_checked',
        'status',
    ];

    protected $casts = [
        'handover_date' => 'datetime',
        'due_date' => 'date',
        'iphone_checked' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function returnRecord()
    {
        return $this->hasOne(ReturnRecord::class, 'rental_id');
    }
}