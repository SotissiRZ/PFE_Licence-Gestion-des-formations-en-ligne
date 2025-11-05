<?php

namespace App\Models;

use App\Models\User;
use App\Models\FormationInteractive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class Paiement extends Model
{
    use HasFactory,Searchable; 
    

    protected $fillable = [
        'user_id',
        'formationInteractive_id',
        'provider',
        'type',
        'paddle_id',
        'invoice_number',
        'status',
        'prix',
        'currency',
        'billed_at'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formation()
    {
        return $this->belongsTo(FormationInteractive::class);
    }
   
    
    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'user_id' => (string) $this->user_id,
            'formation_id' => (string) $this->formation_id, 
            'provider' => (string) $this->provider,
            'type' => (string) $this->type,
            'status' => (string) $this->status,
            'prix' => $this->prix,
        ]);
    }

} 