<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'materiel_id',
        'agent_id',
        'date_affectation',
        'date_restitution_prevue',
        'statut',
    ];

    protected $casts = [
        'date_affectation'        => 'date',
        'date_restitution_prevue' => 'date',
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}