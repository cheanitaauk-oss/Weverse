<?php

namespace App\Models; // Correct for app/Models/ folder

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Album extends Model
{
    protected $fillable = [
        'artist_id',
        'category_id',
        'title',
        'slug',
        'description',
        'release_date',
        'is_preorder',
        'status',
    ];


    public function artist()
    {
        // If Artist is in the same folder (app/Models/Artist.php)
        return $this->belongsTo(Artist::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($album) {
            if (empty($album->slug)) {
                $album->slug = Str::slug($album->title) . '-' . uniqid();
            }
        });
    }
}
