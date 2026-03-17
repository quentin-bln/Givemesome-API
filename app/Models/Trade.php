<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade extends Model
{
    /** @use HasFactory<\Database\Factories\TradeFactory> */
    use HasFactory;

    protected $fillable = [
        'gimes',
        'userfrom_id',
        'userto_id',
    ];

    const UPDATED_AT = null;

    public function userFrom(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userfrom_id');
    }

    public function userTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userto_id');
    }
}
