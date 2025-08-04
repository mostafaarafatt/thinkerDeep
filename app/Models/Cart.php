<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use phpDocumentor\Reflection\Types\This;

class Cart extends Model
{
    protected $fillable = ['user_id', 'session_id', 'merged_at'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<CartItem,$this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
