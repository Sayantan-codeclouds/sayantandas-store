<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    // existing static getter (you can keep it or remove later)
    public static function get($key, $default = null)
    {
        $s = static::where('key', $key)->first();
        return $s ? $s->value : $default;
    }

    // NEW: safer name (avoid conflict with Eloquent)
    public static function getValue(string $key, $default = null)
    {
        $value = static::where('key', $key)->value('value'); // more efficient
        return $value !== null ? $value : $default;
    }

    public static function set($key, $value)
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
