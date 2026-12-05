<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    /** Values the site uses until the admin changes them. */
    public const PRICING_DEFAULTS = ['monthly' => 10, 'yearly' => 80, 'trialDays' => 14, 'maxComputers' => 3];

    /** Price, trial and computer limit shown on the website. */
    public static function pricing(): array
    {
        return Cache::rememberForever('settings.pricing', function () {
            $row = static::find('pricing');

            return array_merge(self::PRICING_DEFAULTS, $row?->value ?? []);
        });
    }

    public static function savePricing(array $values): array
    {
        $clean = array_merge(self::PRICING_DEFAULTS, array_intersect_key($values, self::PRICING_DEFAULTS));
        static::updateOrCreate(['key' => 'pricing'], ['value' => $clean]);
        Cache::forget('settings.pricing');

        return $clean;
    }
}
