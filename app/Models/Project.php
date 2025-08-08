<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'github_link',
        'demo_link',
        'image_url',
    ];

    public function techs()
    {
        return $this->belongsToMany(Tech::class, 'project_tech');
    }
}
