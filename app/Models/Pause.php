<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pause extends Model
{
    use HasFactory;

    protected $table = 'pausen';

    protected $fillable = ['zeit_id', 'start', 'ende', 'dauer'];

    public function zeit()
    {
        return $this->belongsTo(Zeit::class);
    }
}
