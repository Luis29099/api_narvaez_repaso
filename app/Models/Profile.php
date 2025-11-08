<?php

namespace App\Models;

use App\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
            use HasFactory, ApiScopes;

    protected $fillable = ['Photo','Vereda','Phone'];

//listas blancas
    protected $allowIncluded = ['publications','role', 'sentMessages', 'receivedMessages'];
    protected $allowFilter = ['id', 'Photo','Vereda','Phone'];  
    protected $allowSort = ['id', 'Photo','Vereda','Phone'];

    public function publications(){
    return $this->hasMany(Publication::class);
}
public function role(){
    return $this->belongsTo(Role::class);
}
public function user(){
    return $this->belongsTo(User::class);
}
// Mensajes enviados
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sendes_profile_id');
    }

    // Mensajes recibidos
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_profile_id');
    }
}
