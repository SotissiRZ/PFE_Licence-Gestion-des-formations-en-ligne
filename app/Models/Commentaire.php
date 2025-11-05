<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Commentaire extends Model
{
    use HasFactory,Searchable ;
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'Contenu' => (string) $this->Contenu,
            
        ]);
    }
    protected $guarded = [];
    
    protected $fillable = ['user_id', 'cours_id', 'Contenu'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function video()
    {
        return $this->belongsTo(Cours::class,'cours_id' );
    }

    public function videoAuthor($id)
    {
        $video = Cours::findOrFail($id); 
        $auteur=$video->Mail_Instituteur;
        return $auteur;
    }
}
