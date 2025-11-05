<?php

namespace App\Models;


use App\Models\Message;
use Laravel\Paddle\Billable;
use Laravel\Scout\Searchable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use Searchable,Billable;
    
    protected $guarded = [];

    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'id' => (string) $this->id,
            'nom' => (string) $this->nom, 
            'prénom' => (string) $this->prénom,
            'Domaine' => (string) $this->Domaine,
            'Pays' => (string) $this->Pays,

        ]);
    }
    public function getRedirectRoute()
    {
        return match((string)$this->Type) {
            'user' => 'Utilisateur',
            'instructor' => 'Instructor',
            'admin' => 'Admin',
        };
    }

    public function isPremium()
    {
        return $this->is_premium;
    }
    public function likes()
    {
        return $this->belongsToMany(Cours::class, 'likes')->withTimestamps();
    }
    public function contacts()
    {
        return $this->belongsToMany(ContactUs::class ,)->withTimestamps();
    }

    public function questions()
    {
        return
         $this->hasMany(Faq::class, 'user_id');
    }

    public function cours()
    {
        return $this->hasMany(Cours::class ,'user_id');
    }
    public function message()
    {
        return $this->hasMany(Message::class );
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prénom',
        'email',
        'Pays',
        'Domaine',
        'NB_A_Expérience',
        'password',
        'Image',
        'Type',
        'is_premium',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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


    
}
