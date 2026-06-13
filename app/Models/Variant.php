<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'created_by',  // Fix #14: updated_by se ignoraba silenciosamente
        'updated_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function dailyRecords()
    {
        return $this->hasMany(DailyRecord::class);
    }

    public function getInitialStock($date): int
    {
        return $this->dailyRecords()
            ->where('date', '<', $date)
            ->orderByDesc('date')
            ->value('final_quantity') ?? 0;
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}