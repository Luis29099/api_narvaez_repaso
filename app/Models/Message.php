<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = ['content','is_read'];

//listas blancas
    protected $allowIncluded = ['profile'];
    protected $allowFilter = ['id', 'content'];  
    protected $allowSort = ['id', 'content'];

    public function profile(){
    return $this->belongsTo(Profile::class);
}
}
