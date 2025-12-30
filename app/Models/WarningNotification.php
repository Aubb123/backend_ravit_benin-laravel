<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarningNotification extends Model
{
    /** @use HasFactory<\Database\Factories\WarningNotificationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'days_remaining',
        'due_date',
    ];

}
