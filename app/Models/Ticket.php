<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'event_tickets';
    public $timestamps = false;
    protected $guarded = [];

    public function event() { return $this->belongsTo(Event::class); }
    public function registrations() { return $this->hasMany(Registration::class, 'ticket_id'); }

    public function getValidityAttribute()
    {
        return $this->special_validity ? json_decode($this->special_validity, true) : null;
    }

    public function getDescriptionAttribute()
    {
        $v = $this->validity;
        if (!$v) return null;
        if (($v['type'] ?? '') === 'date') return 'Available until ' . Carbon::parse($v['date'])->format('F j, Y');
        if (($v['type'] ?? '') === 'amount') return $v['amount'] . ' tickets available';
        return null;
    }

    public function getCostLabelAttribute()
    {
        $c = (float) $this->cost;
        return number_format($c, $c == floor($c) ? 0 : 2, '.', '') . '.-';
    }
}
