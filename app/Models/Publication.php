<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['Title','Type','Location','Description','Url_imagen','Data'];
    

//listas blancas
    protected $allowIncluded = ['categories','profile'];
    protected $allowFilter = ['id', 'Title','Type','Location','Description','Url_imagen','Data'];  
    protected $allowSort = ['id', 'Title','Type','Location','Description','Url_imagen','Data'];

    public function categories(){
    return $this->belongsToMany(Category::class);
}
public function profile(){
    return $this->belongsTo(Profile::class);
}
}
