<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['nom','contact'];
    //Relation: un fournisseur peut fournir plusieurs equipements
    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }
}
