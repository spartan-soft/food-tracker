<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyRecord extends Model
{
    protected $fillable = [
        'date',
        'variant_id',
        'initial_quantity',
        'daily_input',
        'final_quantity',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // 🔗 Relationships
    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }

     public function getSoldAttribute(): int
    {
        return ($this->initial_quantity + $this->daily_input) - $this->final_quantity;
    }

    public function getTotalAttribute(): float
    {
        return $this->sold * $this->variant->product->unit_price;
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}