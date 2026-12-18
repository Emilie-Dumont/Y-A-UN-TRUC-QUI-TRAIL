<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    // Un post appartient à UNE catégorie (via la colonne category_id)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Un post a PLUSIEURS tags (via la table pivot post_tag)
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}