<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Organizer extends Authenticatable
{
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['password_hash'];

    public function getAuthPassword() { return $this->password_hash; }
    public function events() { return $this->hasMany(Event::class); }
}
