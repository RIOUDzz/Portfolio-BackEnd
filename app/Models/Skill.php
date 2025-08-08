<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Skill extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'image_url',
    ];
    
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * The cache keys used by this model.
     *
     * @var array
     */
    public const CACHE_KEYS = [
        'all' => 'skills.all',
        'with_techs' => 'skills.with_techs',
    ];

    /**
     * The cache tags used by this model.
     *
     * @var array
     */
    public const CACHE_TAGS = ['skills'];

    /**
     * Get the techs for the skill.
     */
    public function techs()
    {
        return $this->hasMany(Tech::class);
    }

    /**
     * Scope a query to only include selected fields.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSelectFields($query)
    {
        return $query->select(['id', 'name', 'image_url']);
    }

    /**
     * Get the cache tags for this model.
     *
     * @return array
     */
    public static function getCacheTags(): array
    {
        return self::CACHE_TAGS;
    }

    /**
     * Get all cache keys for this model.
     *
     * @return array
     */
    public static function getCacheKeys(): array
    {
        return self::CACHE_KEYS;
    }

    /**
     * Clear all cached data for this model.
     *
     * @return void
     */
    public static function clearAllCaches(): void
    {
        if (config('cache.default') !== 'array') {
            Cache::tags(self::getCacheTags())->flush();
        }
        
        foreach (self::getCacheKeys() as $key) {
            Cache::forget($key);
        }
    }
}
