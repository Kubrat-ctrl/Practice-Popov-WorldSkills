<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['date' => 'date'];

    public function organizer() { return $this->belongsTo(Organizer::class); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function channels() { return $this->hasMany(Channel::class); }
    public function registrations() { return $this->hasManyThrough(Registration::class, Ticket::class); }
}
