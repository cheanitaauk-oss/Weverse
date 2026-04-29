<?php

namespace App\Models; // Correct for app/Models/ folder

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = ['artist_id', 'title', 'price'];

    public function artist()
    {
        // If Artist is in the same folder (app/Models/Artist.php)
        return $this->belongsTo(Artist::class);
    }
}