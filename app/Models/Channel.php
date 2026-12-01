<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function event() { return $this->belongsTo(Event::class); }
    public function rooms() { return $this->hasMany(Room::class); }
}
