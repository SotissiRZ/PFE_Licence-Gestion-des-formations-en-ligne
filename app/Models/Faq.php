<?php

namespace App\Models;

use App\Models\User;
use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faq extends Model
{
    use HasFactory,Searchable; 
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'Question' => (string) $this->Question,
            'Reponse' => (string) $this->Reponse,
        ]);
    }

    protected $fillable = ['user_id', 'Question','Reponse'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
   
} 