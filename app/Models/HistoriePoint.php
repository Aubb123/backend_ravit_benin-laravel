<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoriePoint extends Model
{
    /** @use HasFactory<\Database\Factories\HistoriePointFactory> */
    use HasFactory;

    protected $fillable = [
        'token',
        'user_id',
        'admin_id',
        'points',
        'amount_fcfa',
        'conversion_rate',
        'type',
    ];

    // Relation avec l'utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
}
