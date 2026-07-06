<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MouvementStock extends Model
{
    use HasFactory;

    protected $table = 'mouvements_stock';

    protected $fillable = [
        'magasin_id',
        'materiel_id',
        'type_mouvement',
        'quantite',
        'motif',
        'date_mouvement',
    ];

    protected $casts = [
        'date_mouvement' => 'datetime',
    ];

    public function magasin()
    {
        return $this->belongsTo(Magasin::class);
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }
}