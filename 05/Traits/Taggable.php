<?php

namespace App\Traits;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Taggable
{
    public function logs(): MorphMany
    {
        return $this->morphMany(Tag::class, 'taggable');
    }
}