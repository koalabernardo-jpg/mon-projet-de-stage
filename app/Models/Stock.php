<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'magasin_id',
        'materiel_id',
        'quantite',
        'stock_alerte',
        'date_mise_a_jour',
    ];

    protected $casts = [
        'date_mise_a_jour' => 'datetime',
    ];

    public function magasin()
    {
        return $this->belongsTo(Magasin::class);
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }

    // Vérifie si le stock est en alerte
    public function enAlerte(): bool
    {
        return $this->quantite <= $this->stock_alerte;
    }
}