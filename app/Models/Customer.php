<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id', 'date_of_birth', 'phone_number', 'total_spent', 'last_login_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
