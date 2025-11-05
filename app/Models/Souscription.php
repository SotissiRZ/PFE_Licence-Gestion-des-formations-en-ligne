<?php

namespace App\Models;

use App\Models\User;
use App\Models\Paiement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class Souscription extends Model
{
    use HasFactory,Searchable; 

    protected $fillable = [
        'trial_ends_at',
        'trial_starts_at',
        'user_id', 
        'transaction_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function transaction()
    {
        return $this->belongsTo(Paiement::class, 'transaction_id');
    }
    
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'trial_starts_at' => $this->trial_starts_at->timestamp,
            'trial_ends_at' => $this->trial_ends_at->timestamp,
        ]);
    }
} 