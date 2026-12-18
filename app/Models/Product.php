<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
     // Un produit appartient à UNE catégorie (via la colonne category_id)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
