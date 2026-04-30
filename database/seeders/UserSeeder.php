<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \App\Core\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'root@email.dev';
        $user = User::where('email', $email)->first();
        
        if ($user) {
            return ;            
        }
        User::create([
            'active' => true,
            'name' => 'Admin',
            'last_name' => 'Adminovich',
            'email' => $email,
            'password' => bcrypt('dev'),
        ])->save();
    }
}
