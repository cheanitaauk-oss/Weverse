<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumImage extends Model
{
    protected $fillable = [
        'version_id',
        'image_url',
        'display_order',
        'is_thumbnail'
    ];

    public function version()
    {
        return $this->belongsTo(AlbumVersion::class);
    }
}
