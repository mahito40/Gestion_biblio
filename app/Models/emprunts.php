<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class emprunts extends Model
{
    protected $table = 'emprunts';
    protected $fillable = [
        'user_id',
        'livres_id',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour_effective',
        'statut',
    ];
    public function livres(){
        return $this->belongsTo(livres::class, 'livres_id');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}
