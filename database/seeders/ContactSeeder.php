<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * Creates 5 contacts for each existing user in the database.
     */
    public function run(): void
    {
        User::all()->each(function (User $user) {
            Contact::factory()->count(5)->create(['user_id' => $user->id]);
        });
    }
}
