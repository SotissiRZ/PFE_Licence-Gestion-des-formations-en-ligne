<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class ContactUs extends Model 
{
    protected $table = 'contactus'; 
    use HasFactory,Searchable;
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'Sujet' => (string) $this->Sujet,
            'Contenu' => (string) $this->Contenu,
            'Nom' => (string) $this->Nom,
        ]);
    }

    protected $fillable = ['user_id', 'Nom','Prénom','Email','Sujet','Contenu','Lu'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
   
}
 