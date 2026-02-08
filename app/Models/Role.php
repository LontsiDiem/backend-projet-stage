<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    //Colonnes modifiables
    protected $fillable = ['nomRole'];

    //Relation : un role peut etre attribué à plusieurs utilisateurs
    public function users()
    {
        return $this->hashMany(User::class);
    }
}
