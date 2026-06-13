<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashRegister extends Model
{
    protected $fillable = [
        'date',
        'system_total',
        'real_total',
        'difference',
        'created_by',
        'updated_by',
        'is_closed',
        'closed_at',
        'closed_by',
    ];

    protected $casts = [
        'date'      => 'date',
        'is_closed' => 'boolean',
        'closed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
}