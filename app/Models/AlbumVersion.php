<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumVersion extends Model
{
    protected $fillable = [
        'album_id',
        'version_name',
        'sku',
        'price',
        'stock_quantity',
        'weight_grams',
        'is_active'
    ];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }


    public function images()
    {
        return $this->hasMany(AlbumImage::class, 'version_id');
    }
}
