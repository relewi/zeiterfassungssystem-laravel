<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projekt extends Model
{
    use HasFactory;
    protected $table = 'projekt';
    protected $fillable = ['standort_id', 'titel', 'start', 'ende', 'dauer'];

    public function standort()
    {
        return $this->belongsTo(Standort::class);
    }

    public function user()
    {
        return $this->belongsToMany(User::class);
    }

}
