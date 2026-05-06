<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Standort extends Model
{
    use HasFactory;

    protected $table = 'standorts';

    protected $fillable = ['titel', 'ort', 'plz', 'straße', 'hausnummer'];

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function projekt()
    {
        return $this->belongsTo(Projekt::class);
    }
}
