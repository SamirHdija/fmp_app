<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'cne_std ',
        'descriptionN',
        'dateNotification',    
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
