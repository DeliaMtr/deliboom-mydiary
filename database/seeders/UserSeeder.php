<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Seeder;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // (admin)
        User::create([
            'name'     => 'Admin DeliBoOm',
            'email'    => 'admin@deliboom.test',
            'password' => 'password',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);
 
        // (user biasa)
        User::create([
            'name'     => 'Hareyln',
            'email'    => 'user@deliboom.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}