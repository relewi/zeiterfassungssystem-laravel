<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Urlaubsantrag extends Model
{
    // Tabelle manuell setzen
    protected $table = 'urlaubsantraege';

    protected $fillable = [
        'user_id',
        'start_datum',
        'end_datum',
        'kommentar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

