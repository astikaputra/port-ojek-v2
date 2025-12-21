<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Get setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value
     */
    public static function setValue($key, $value, $type = 'string', $group = 'general', $description = null, $isPublic = false)
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'group' => $group,
                'description' => $description,
                'is_public' => $isPublic,
            ]
        );

        return $setting;
    }

    /**
     * Get all settings grouped by group
     */
    public static function getGroupedSettings()
    {
        return self::all()->groupBy('group');
    }

    /**
     * Get settings by group
     */
    public static function getSettingsByGroup($group)
    {
        return self::where('group', $group)->get();
    }

    /**
     * Cast value based on type
     */
    public function getCastedValueAttribute()
    {
        switch ($this->type) {
            case 'integer':
            case 'int':
                return (int) $this->value;
            case 'float':
            case 'double':
                return (float) $this->value;
            case 'boolean':
            case 'bool':
                return (bool) $this->value;
            case 'array':
            case 'json':
                return json_decode($this->value, true);
            default:
                return $this->value;
        }
    }
}