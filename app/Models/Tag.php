<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    // Un tag est sur PLUSIEURS posts (via la table pivot post_tag)
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}