<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Bisma Arumsyach',
                'username' => 'Bisma',
                'email' => 'bismaghizalio@gmail.com',
                'role' => 'super_admin',
                'password' => bcrypt('superadmin')
            ],
            [
                'name' => 'admin1',
                'username' => 'admin1',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' =>bcrypt('admin1')
            ]
        ];

        foreach ($users as $key => $val) {
            User::create($val);
        }

        
    }
}