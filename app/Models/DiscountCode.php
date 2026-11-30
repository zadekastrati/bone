<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountCode extends Model
{
    protected $fillable = [
        'code',
        'label',
        'percent_off',
        'unlimited_uses',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'percent_off' => 'integer',
        'unlimited_uses' => 'boolean',
        'used_at' => 'datetime',
    ];

    public function usedByOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'used_by_order_id');
    }

    /**
     * An unlimited-uses code (ambassador/influencer codes meant to be shared
     * publicly) never gets claimed, so it's never "used up" — the
     * first-order-only check elsewhere is what stops any one customer from
     * reusing it.
     */
    public function isUsed(): bool
    {
        if ($this->unlimited_uses) {
            return false;
        }

        return $this->used_at !== null;
    }
}
