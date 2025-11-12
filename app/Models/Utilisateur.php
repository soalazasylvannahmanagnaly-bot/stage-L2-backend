<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false; // ou true si ta table a created_at/updated_at

    protected $fillable = [
        'nom_utilisateur',
        'email_utilisateur',
        'password_utilisateur',
    ];
}
