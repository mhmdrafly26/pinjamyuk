<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_id',
        'user_id',
        'amount',
        'payment_status',
        'paid_at',
        'payment_notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function returnRecord()
    {
        return $this->belongsTo(ReturnRecord::class, 'return_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}