<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['registration_code', 'login_token'];
}
