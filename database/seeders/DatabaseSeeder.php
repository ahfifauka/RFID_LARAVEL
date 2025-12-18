<?php

namespace Database\Seeders;

use App\Models\SmartHome;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name'  => 'Ahfi Fauka Pranata',
            'email' => 'admin@admin.com',
            'password'  => Hash::make('admin123'),
            'rfid_tag'  => '025C385B'
        ]);
        $object = [
            [
                'objek' => 'tv',
                'status' => 0,
                'pin' => 5,
            ],
            [
                'objek' => 'kulkas',
                'status' => 0,
                'pin' => 4,
            ],
            [
                'objek' => 'kipas',
                'status' => 0,
                'pin' => 0,
            ],
            [
                'objek' => 'lampu 3',
                'status' => 0,
                'pin' => 1,
            ],
            [
                'objek' => 'Lampu 2',
                'status' => 0,
                'pin' => 14,
            ],
            [
                'objek' => 'Lampu 3',
                'status' => 0,
                'pin' => 12,
            ],

        ];
        foreach ($object as $index => $item) {
            SmartHome::create([
                'objek' => $item['objek'],
                'status' => $item['status'],
                'pin' => $item['pin']
            ]);
        }
    }
}
