<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class livres extends Model
{
    protected $table = 'livres';
    protected $fillable = [
        'titre',
        'auteur',
        'categories_id',
        'isbn',
        'exemplaire',
        'annee',
        'image_couverture'
    ];
    public function categorie()
    {
        return $this->belongsTo(categories::class, 'categories_id');
    }
}
