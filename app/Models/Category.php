<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nom', 'description'];

    // Une catégorie a plusieurs incidents
    public function incidents()
    {
        return $this->hasMany(Incident::class, 'categorie_id');
    }
}
