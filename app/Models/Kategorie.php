<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategorie extends Model
{
    use HasFactory;
    protected $table = 'kategorien';
    protected $fillable = ['projekt', 'pause', 'urlaub', 'krank'];

    public function zeit()
    {
        return $this->hasMany(Zeit::class);
    }
}
