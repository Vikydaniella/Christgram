<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'church_id',
        'amount',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'date',
    ];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }
}