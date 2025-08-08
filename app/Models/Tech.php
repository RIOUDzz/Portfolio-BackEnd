<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Tech extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'skill_id',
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
        'all' => 'techs.all',
    ];

    /**
     * The cache tags used by this model.
     *
     * @var array
     */
    public const CACHE_TAGS = ['techs'];

    /**
     * Get the skill that owns the tech.
     */
    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    /**
     * The projects that belong to the tech.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_tech');
    }

    /**
     * Scope a query to only include selected fields.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSelectFields($query)
    {
        return $query->select(['id', 'name', 'skill_id', 'image_url']);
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
