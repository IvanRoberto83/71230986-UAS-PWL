<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Rina Wijaya',
                'email' => 'admin@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'dimas@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
        ];
        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}