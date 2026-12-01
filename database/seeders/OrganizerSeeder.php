<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OrganizerSeeder extends Seeder
{
    public function run(): void
    {
        $demo = [
            1 => ['name' => 'Organizerdemo1', 'slug' => 'demo1', 'email' => 'demo1@worldskills.org', 'password' => 'demopass1'],
            2 => ['name' => 'Organizerdemo2', 'slug' => 'demo2', 'email' => 'demo2@worldskills.org', 'password' => 'demopass2'],
        ];

        foreach ($demo as $id => $o) {
            DB::table('organizers')->updateOrInsert(
                ['id' => $id],
                ['name' => $o['name'], 'slug' => $o['slug'], 'email' => $o['email'], 'password_hash' => Hash::make($o['password'])]
            );
        }
    }
}
