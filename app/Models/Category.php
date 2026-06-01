<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'status'];

    /**
     * All videos that belong to the category.
     */
    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    /**
     * All images that belong to the category.
     */
    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }

    /**
     * The latest 3 videos (use for homepage previews only).
     */
    public function latestVideos(): HasMany
    {
        return $this->videos()->latest()->limit(3);
    }

    /**
     * The latest 3 images (use for homepage previews only).
     */
    public function latestImages(): HasMany
    {
        return $this->images()->latest()->limit(3);
    }
}
