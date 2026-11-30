<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Table::insert([
            ['name' => 'Bàn 1 (2 người)', 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Bàn 2 (2 người)', 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Bàn 3 (4 người)', 'capacity' => 4, 'status' => 'available'],
            ['name' => 'Bàn 4 (4 người)', 'capacity' => 4, 'status' => 'available'],
            ['name' => 'Bàn 5 (6 người)', 'capacity' => 6, 'status' => 'available'],
            ['name' => 'Bàn VIP', 'capacity' => 10, 'status' => 'available'],
        ]);
    }
}
