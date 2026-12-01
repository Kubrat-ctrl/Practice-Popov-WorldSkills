<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OrganizerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('organizers')->where('id', 1)->update(['password_hash' => Hash::make('demopass1')]);
        DB::table('organizers')->where('id', 2)->update(['password_hash' => Hash::make('demopass2')]);
    }
}