<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;


class Message extends Model
{
    use HasFactory; 
    use HasFactory, Searchable;

    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'id' => (string) $this->id,
            'Destinataire' => (string) $this->Destinataire,
            'Message' => (string) $this->Message,
        ]);
    }
 
    protected $fillable = [
        'user_id',
        'Destinataire',
        'Message', 
        'Lu'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


} 