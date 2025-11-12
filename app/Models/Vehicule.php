<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;

    protected $table = "vehicules";
    protected $primaryKey = 'id_vehicule';
    public $timestamps = false;

    protected $fillable = [
       'immatriculation',
        'marque',
        'modele',
        'annee',
        'statut',
    ];

    // 🔗 Relation avec Mission
    public function missions()
    {
        return $this->hasMany(Mission::class, "vehicule_id", "id_vehicule");
    }

    // 🔧 Relation avec Entretien
    public function entretiens()
    {
        return $this->hasMany(Entretien::class, "vehicule_id", "id_vehicule");
    }

    // ⛽ Relation avec Carburant
    public function carburants()
    {
        return $this->hasMany(Carburant::class, "vehicule_id", "id_vehicule");
    }
}
