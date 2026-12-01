<?php
namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;

trait OwnsEvent
{
    // tenant isolation: only events of the logged-in organizer, otherwise 404
    protected function mineEvent($id)
    {
        return Event::where('organizer_id', Auth::guard('organizer')->id())->findOrFail($id);
    }
}
