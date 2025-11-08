<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
        use HasFactory, ApiScopes;

    protected $fillable = ['Event_notifications'];

//listas blancas
    protected $allowIncluded = ['publication'];
    protected $allowFilter = ['id', 'Event_notifications'];  
    protected $allowSort = ['id', 'Event_notifications'];

    public function publication(){
    return $this->belongsTo(Publication::class);
}
}
