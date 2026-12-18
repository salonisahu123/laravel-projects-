<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value'];

    public static function getMap(): array
    {
        return static::pluck('value', 'key')->all();
    }

    public static function setMany(string $group, array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value]
            );
        }
    }
}
