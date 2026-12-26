<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'rental_id',
        'return_date',
        'final_condition',
        'final_condition_notes',
        'is_late',
        'late_days',
        'daily_fine_rate',
        'total_fine',
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'is_late' => 'boolean',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class, 'return_id');
    }
}