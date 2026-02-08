<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = ['type','date_heure','motif','destination','users_id'];

    //Relation: un mouvement est effectué par un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Relation: un mouvement peut concerner plusieurs équipements
    public function equipments()
    {
        return $this->belongsToMany(Equipment::class);
    }
}
