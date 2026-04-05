<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'titre',
        'description', 
        'type',
        'statut',
        'priorite',
        'url_suspecte',
        'user_id',
        'categorie_id'
    ];

    // Un incident appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un incident appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }
}

