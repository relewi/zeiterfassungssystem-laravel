<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    //  protected $guarded = [];

    protected $fillable = [
        'position_id',
        'standort_id',
        'name',
        'vorname',
        'nachname',
        'email',
        'is_admin',
        'password',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function standort()
    {
        return $this->belongsTo(Standort::class);
    }

    public function zeit()
    {
        return $this->hasMany(Zeit::class);
    }

    public function projekt()
    {
        return $this->belongsToMany(Projekt::class);
    }

    public function zeiten()
{
    return $this->hasMany(\App\Models\Zeit::class);
}

}
