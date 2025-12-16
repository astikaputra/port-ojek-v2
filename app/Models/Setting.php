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

    /**
     * Get setting value dengan type casting
     */
    public function getValueAttribute($value)
    {
        switch ($this->type) {
            case 'integer':
                return (int) $value;
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'json':
                return json_decode($value, true);
            case 'array':
                return explode(',', $value);
            default:
                return $value;
        }
    }

    /**
     * Set setting value
     */
    public function setValueAttribute($value)
    {
        switch ($this->type) {
            case 'json':
                $this->attributes['value'] = json_encode($value);
                break;
            case 'array':
                $this->attributes['value'] = is_array($value) ? implode(',', $value) : $value;
                break;
            case 'boolean':
                $this->attributes['value'] = $value ? 'true' : 'false';
                break;
            default:
                $this->attributes['value'] = (string) $value;
        }
    }

    /**
     * Scope untuk group tertentu
     */
    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    /**
     * Scope untuk setting public
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Get setting by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting by key
     */
    public static function setValue($key, $value, $type = 'string', $group = 'general', $description = null)
    {
        $setting = self::where('key', $key)->first();
        
        if (!$setting) {
            $setting = new self();
            $setting->key = $key;
            $setting->type = $type;
            $setting->group = $group;
            $setting->description = $description;
        }
        
        $setting->value = $value;
        $setting->save();
        
        return $setting;
    }

    /**
     * Get all settings as array
     */
    public static function getAllSettings()
    {
        return self::all()->pluck('value', 'key')->toArray();
    }

    /**
     * Get settings by group as array
     */
    public static function getSettingsByGroup($group)
    {
        return self::where('group', $group)->get()->pluck('value', 'key')->toArray();
    }
}