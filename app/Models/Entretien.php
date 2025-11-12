<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entretien extends Model
{
    use HasFactory;

    // Nom de la table associée
    protected $table = "entretiens";

    // Clé primaire
    protected $primaryKey = "id_entretien";

    // Activer les timestamps (created_at, updated_at)
    public $timestamps = true;

    // Champs autorisés pour l'assignation de masse
    protected $fillable = [
        "date_entretien",
        "description",
        "cout",
        "garage",
        "vehicule_id",
        "chauffeur_id",
        "mission_id",
    ];

    /**
     * 🚗 Relation : cet entretien appartient à un véhicule
     */
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, "vehicule_id", "id_vehicule");
    }

    /**
     * 👨‍✈️ Relation : cet entretien appartient à un chauffeur
     */
    public function chauffeur()
    {
        return $this->belongsTo(Chauffeur::class, "chauffeur_id", "id_chauffeur");
    }

    /**
     * 🧭 Relation : cet entretien est lié à une mission
     */
    public function mission()
    {
        return $this->belongsTo(Mission::class, "mission_id", "id_mission");
    }

    /**
     * Optionnel : méthode pour retourner un résumé complet de l'entretien
     * incluant le véhicule, le chauffeur et la mission
     */
    public function getFullDetailsAttribute()
    {
        return [
            'id' => $this->id_entretien,
            'date_entretien' => $this->date_entretien,
            'description' => $this->description,
            'cout' => $this->cout,
            'garage' => $this->garage,
            'vehicule' => $this->vehicule,
            'chauffeur' => $this->chauffeur,
            'mission' => $this->mission,
        ];
    }
}
