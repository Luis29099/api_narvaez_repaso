<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, ApiScopes;
     protected $fillable = ['type_publication'];

//listas blancas
    protected $allowIncluded = ['publications'];
    protected $allowFilter = ['id', 'type_publication'];  
    protected $allowSort = ['id', 'type_publication'];

    public function publications(){
    return $this->belongsToMany(Publication::class);
}


}
