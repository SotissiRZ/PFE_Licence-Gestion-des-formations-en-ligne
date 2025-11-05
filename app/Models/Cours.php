<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Paddle\Billable;

class Cours extends Model
{
    protected $table = 'cours';
    use HasFactory;
    use Searchable;

    protected $guarded = []; 

    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'id' => (string) $this->id,
            'Domaine' => (string) $this->Domaine,
            'Catégorie' => (string) $this->Catégorie,
            'Titre' => (string) $this->Titre,
            'Langue' => (string) $this->Langue,
            'Prix' => (integer) $this->Prix,
            'Description' => (string) $this->Description,
        ]);
    }
     /**
     * The attributes that are mass assignable.
     *
     */
    protected $fillable = [
        'Catégorie',
        'Domaine',
        'Format',
        'Langue',
        'user_id',
        'Titre',
        'Contenu',
        'Miniature',
        'Niveau',
        'Prix',
        'Mail_Instituteur',
        'Description','views', 'likes',
    ];

    public function comments()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    public function isLikedBy(User $user)
    {
        //dd($user);
       // return $this->likes->contains($user);
    }
}
