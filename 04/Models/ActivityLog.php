<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityLogFactory> */
    use HasFactory;

       protected $fillable = [
        'message', 
        'user_id', 
        'loggable_id', 
        'loggable_type'
    ];

    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }
}
