<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiHelpers;
use App\Http\Controllers\Controller;
use App\Http\Requests\AttendeeLoginRequest;
use App\Models\Attendee;
use Illuminate\Http\Request;

class ApiAuthController extends Controller
{
    use ApiHelpers;

    public function login(AttendeeLoginRequest $r)
    {
        $attendee = Attendee::where('lastname', $r->lastname)
            ->where('registration_code', $r->registration_code)->first();
        if (!$attendee) return $this->msg('Invalid login', 401);

        $attendee->login_token = md5($attendee->username);
        $attendee->save();

        return response()->json([
            'firstname' => $attendee->firstname,
            'lastname' => $attendee->lastname,
            'username' => $attendee->username,
            'email' => $attendee->email,
            'token' => $attendee->login_token,
        ]);
    }

    public function logout(Request $r)
    {
        $attendee = $this->attendeeByToken($r);
        if (!$attendee) return $this->msg('Invalid token', 401);
        $attendee->login_token = '';
        $attendee->save();
        return $this->msg('Logout success', 200);
    }
}