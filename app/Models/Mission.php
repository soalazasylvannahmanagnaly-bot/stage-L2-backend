<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;

    protected $table = "missions";
    protected $primaryKey = "id_mission";
    public $timestamps = false;

   protected $fillable = [
    "objet",
    "client",
    "lieu_depart",
    "lieu_arrivee",
    "date_depart",
    "date_retour",
    "kilometrage",
    "remarque",
    "vehicule_id",
    "chauffeur_id",
];


    // 🚗 Relation avec le véhicule
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, "vehicule_id", "id_vehicule");
    }

    // 👨‍✈️ Relation avec le chauffeur
    public function chauffeur()
    {
        return $this->belongsTo(Chauffeur::class, "chauffeur_id", "id_chauffeur");
    }

    
}
