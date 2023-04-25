<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom', // add any other attributes that you want to allow mass assignment for
        'apogee',
        'niveau',
        'genre',
        'datenaissance',
        'telephone',
        'address',
        'email_perso',
        'email_academic',
        'password'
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
