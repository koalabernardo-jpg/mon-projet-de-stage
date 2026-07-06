<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Magasin extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'localisation'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }
}