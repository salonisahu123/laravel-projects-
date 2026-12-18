<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = ['key', 'value'];

    /**
     * Get setting value by key with a fallback
     */
    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting || $setting->value === null) {
            return $default;
        }

        $decoded = json_decode($setting->value, true);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $setting->value;
    }

    /**
     * Set setting value by key
     */
    public static function set($key, $value)
    {
        $val = (is_array($value) || is_object($value)) ? json_encode($value) : (string) $value;
        return static::updateOrCreate(['key' => $key], ['value' => $val]);
    }

    /**
     * Get complete App Config object formatted for Flutter API
     */
    public static function getAppConfig(): array
    {
        $defaultPricing = [
            'private' => [
                'is_free' => false,
                'fee' => 999,
                'subscription_required' => true,
            ],
            'public' => [
                'is_free' => true,
                'fee' => 0,
                'subscription_required' => false,
            ],
            'government' => [
                'is_free' => true,
                'fee' => 0,
                'subscription_required' => false,
            ],
        ];

        $pricingRules = static::get('shop_pricing_rules', $defaultPricing);
        
        // Ensure proper boolean casting
        foreach ($pricingRules as $type => $rule) {
            $pricingRules[$type]['is_free'] = filter_var($rule['is_free'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $pricingRules[$type]['fee'] = (int) ($rule['fee'] ?? 0);
            $pricingRules[$type]['subscription_required'] = filter_var($rule['subscription_required'] ?? false, FILTER_VALIDATE_BOOLEAN);
        }

        $rawFreeTrial = static::get('free_trial_enabled', 'false');
        $freeTrial = filter_var($rawFreeTrial, FILTER_VALIDATE_BOOLEAN);
        $maxFreeShops = (int) static::get('max_free_shops_per_user', 1);

        return [
            'shop_pricing_rules' => $pricingRules,
            'free_trial_enabled' => $freeTrial,
            'max_free_shops_per_user' => $maxFreeShops,
        ];
    }
}
