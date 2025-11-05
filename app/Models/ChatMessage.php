<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class ChatMessage extends Model
{   
    protected $table = 'chatmessages';
    use HasFactory,Searchable; 
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'Contenu' => (string) $this->Contenu,
        ]);
    }
    protected $guarded = [];
   
    protected $fillable = ['user_id', 'Contenu'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}