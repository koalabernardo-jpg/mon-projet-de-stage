<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Materiel extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_unique',
        'designation',
        'categorie_id',
        'statut',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }

    public function rebut()
    {
        return $this->hasOne(Rebut::class);
    }

    // Affectation active en cours
    public function affectationActive()
    {
        return $this->hasOne(Affectation::class)
                    ->where('statut', 'en_cours')
                    ->latest();
    }
}