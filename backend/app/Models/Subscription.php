<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = ['user_id', 'plan', 'status', 'trial_ends_at', 'renews_at', 'cancelled_at', 'provider_id'];

    protected function casts(): array
    {
        return ['trial_ends_at' => 'datetime', 'renews_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** trial and active plans can use the plugins. */
    public function grantsAccess(): bool
    {
        return in_array($this->status, ['trial', 'active'], true);
    }
}
