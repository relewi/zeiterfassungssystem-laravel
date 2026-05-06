<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Kategorie;
use App\Models\Pause; 

class Zeit extends Model
{
    use HasFactory;

    protected $table = 'zeit';

    protected $fillable = ['kategorie_id', 'user_id', 'start', 'ende', 'dauer', 'datum'];

    protected $casts = [
        'start' => 'datetime',
        'ende' => 'datetime',
        // 'datum' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategorie()
    {
        return $this->belongsTo(Kategorie::class);
    }

    public function pausen()
    {
        return $this->hasMany(Pause::class);
    }
}
