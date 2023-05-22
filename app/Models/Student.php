<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;


    protected $fillable = [
        'apogee',
        'cne',
        'niveau',
        'prenom',
        'nom',
        'genre',
        'datenaissance',
        'email_perso',
        'email_academic',
        'address',
        'telephone',
        'password',
        'date_debut',
        'date_fin',
        'description'
    ];


    public function modules()
    {
        return $this->hasMany(Module::class);
    }
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }
    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email_academic');
    }
}
