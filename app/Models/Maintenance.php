<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = ['type','date','description','statut','equipment_id'];

    //Relation: une maintenace concerne un equipement
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
