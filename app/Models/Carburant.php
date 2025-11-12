<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carburant extends Model
{
    use HasFactory;

    protected $table = 'carburants';
    protected $primaryKey = 'id_carburant';
    public $timestamps = false;

    protected $fillable = [
        'station',
        'emplacement',
        'produit',
        'quantite',
        'prix_total',
        'date_achat',
        'scan_recu',
        'vehicule_id',
    ];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id', 'id_vehicule');
    }
}
