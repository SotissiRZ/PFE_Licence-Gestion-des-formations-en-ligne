<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormationInteractive extends Model
{
    protected $table = 'formationinteractives';
    use HasFactory;
    use Searchable;

    protected $guarded = [];

    public function toSearchableArray()
    {
        return array_merge($this->toArray(),[
            'id' => (string) $this->id, 
            'Domaine' => (string) $this->Domaine,
            'Titre' => (string) $this->Titre,
            'Prix' => (integer) $this->Prix,
            'Description' => (string) $this->Description,
           
        ]);
    }
     /**
     * The attributes that are mass assignable.
     *
     */
    protected $fillable = [
        'Domaine',
        'Titre',
        'Prix',
        'Nb_séances',
        'Image',
        'Description',
        'Mail_Instituteur',
        'programme',
    ];

    public function payments()
    {
        return $this->hasMany(Paiement::class, 'formation_id', 'id');
    }

    public function totalPayments()
    {
        return $this->payments()->sum('prix');
    }

    public function showNA($id)
    {
        $paymentCount = Paiement::where('formation_id', $id)->count();

        return $paymentCount;
    }
}
