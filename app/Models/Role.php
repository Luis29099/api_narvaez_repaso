<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['nombre'];
    

//listas blancas
    protected $allowIncluded = ['profiles'];
    protected $allowFilter = ['id', 'nombre'];  
    protected $allowSort = ['id', 'nombre'];

    public function profiles(){
    return $this->hasMany(Profile::class);
}

}
