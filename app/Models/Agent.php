<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'service_direction'];

    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    // Accesseur : nom complet
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}