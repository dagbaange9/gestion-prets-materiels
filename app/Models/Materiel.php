<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'category_id',
        'nom',
        'description',
        'numero_serie',
        'quantite_disponible',
        'etat',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    public function estEmpruntable(): bool
    {
        return $this->etat === 'disponible' && $this->quantite_disponible > 0;
    }
}