<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'type', 'receiver_name', 'phone_number',
        'address_line1', 'city', 'country_code', 'is_default'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
