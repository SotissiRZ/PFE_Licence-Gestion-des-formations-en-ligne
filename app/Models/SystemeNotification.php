<?php

namespace App\Models;

use App\Models\User;
use App\Models\FormationInteractive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class SystemeNotification extends Model
{
    protected $table = 'systemenotifications';
    use HasFactory,Searchable; 
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'message' => (string) $this->message,
        ]);
    }

    protected $fillable = ['user_id', 'formation_id','message'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function formation()
    {
        return $this->belongsTo(FormationInteractive::class, 'formation_id');
    }
   
} 