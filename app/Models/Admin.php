<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $table = 'admins';
    protected $primaryKey = 'id_admin';
    public $incrementing = true;
    public $timestamps = false; // Ajoutez ceci si vous n'avez pas de colonnes created_at/updated_at

    protected $fillable = [
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed', // Laravel 10+ : hash automatique
    ];
}