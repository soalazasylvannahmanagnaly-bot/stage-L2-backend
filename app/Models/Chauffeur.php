<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chauffeur extends Model
{
    use HasFactory;

    protected $table = "chauffeurs";
    protected $primaryKey = "id_chauffeur";
    public $timestamps = false;

    protected $fillable = [
        "nom",
        "prenom",
        "telephone",
        "statut",
    ];

    // 🔗 Relation avec les missions
    public function missions()
    {
        return $this->hasMany(Mission::class, "chauffeur_id", "id_chauffeur");
    }

    // 🔧 Relation avec les entretiens
    public function entretiens()
    {
        return $this->hasMany(Entretien::class, "chauffeur_id", "id_chauffeur");
    }

    // ⛽ Relation avec les carburants
    public function carburants()
    {
        return $this->hasMany(Carburant::class, "chauffeur_id", "id_chauffeur");
    }
}
