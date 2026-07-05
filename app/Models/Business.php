<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'name',
        'owner_name',
        'email',
        'phone',
        'address',
        'city',
        'category',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
