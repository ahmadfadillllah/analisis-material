<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::insert([
            'uuid' => (string) Uuid::uuid4()->toString(),
            'name' => 'Administrator',
            'username' => 'admin',
            'role' => 'admin',
            'email' => Str::random(10).'@example.com',
            'password' => Hash::make('1234qwer'),
        ]);
    }
}
