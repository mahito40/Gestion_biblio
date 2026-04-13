<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categories extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'nom',
        
    ];
    public function livres()
{
    return $this->hasMany(livres::class, 'categories_id');
}
}
