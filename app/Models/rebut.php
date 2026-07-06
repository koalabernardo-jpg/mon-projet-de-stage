<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rebut extends Model
{
    use HasFactory;

    protected $fillable = [
        'materiel_id',
        'motif_rebut',
        'date_mise_au_rebut',
        'valide_par',
    ];

    protected $casts = [
        'date_mise_au_rebut' => 'date',
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }
}