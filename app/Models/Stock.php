<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['quantiteDisponible', 'seuilAlerte'];

    //Relation: un stock contient plusieurs équipements
    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }
}
