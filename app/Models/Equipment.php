<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
      'designation','codeInterne','numeroSerie','categorie',
      'marque','modele','localisation','dateAcquisition',
      'garantie','etat','prixAchat','suppliers_id','stock_id'  
    ];

    //Relation: un equipement appartient à un fournisseur
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    } 

    //Relation: un equipement appartient à un stock
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }

    //Relation : un équipement peut avoir plusieurs maintenaces
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    //Relation: un equipement peut apparaitre dans plusieurs mouvements
    public function movements()
    {
        return $this->belongsToMany(Movement::class);
    }
}
