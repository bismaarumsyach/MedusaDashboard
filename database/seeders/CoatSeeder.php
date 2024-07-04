<?php

namespace Database\Seeders;

use App\Models\Coat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coat = [
            [
                'jeniscoat' => 'undercoat',
            ],
            [
                'jeniscoat' => 'topcoat',
            ],
            
         
        ];

        foreach ($coat as $c) {
            Coat::create($c);
        }
    }
}
