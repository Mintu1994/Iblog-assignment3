<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email','mintu@gmail.com')->first();

        if ($user) {
            $user->update(['role' => 'admin']);
            echo "User {$user->name} is now admin! ✅\n";
        } else {
            echo "User not found. Please register first.\n";
        }
    }
}
