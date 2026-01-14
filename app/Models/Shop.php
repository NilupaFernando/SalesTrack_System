<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shop extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'phone',
        'notification_method',
        'notification_value',
    ];

    public function invoices()
    {
        return $this->hasMany(\App\Models\Invoice::class);
    }
}

