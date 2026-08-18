<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'user_id',
        'materiel_id',
        'date_emprunt',
        'date_prevue_retour',
        'date_effective_retour',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_emprunt' => 'date',
            'date_prevue_retour' => 'date',
            'date_effective_retour' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }
}