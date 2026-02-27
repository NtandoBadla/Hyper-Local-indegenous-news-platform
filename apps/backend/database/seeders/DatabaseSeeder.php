<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ward;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create wards
        $wards = [
            [
                'name' => 'Ward 1 - Durban Central',
                'code' => 'ETH-W001',
                'municipality' => 'eThekwini',
                'province' => 'KwaZulu-Natal',
            ],
            [
                'name' => 'Ward 2 - Umlazi',
                'code' => 'ETH-W002',
                'municipality' => 'eThekwini',
                'province' => 'KwaZulu-Natal',
            ],
            [
                'name' => 'Ward 3 - KwaMashu',
                'code' => 'ETH-W003',
                'municipality' => 'eThekwini',
                'province' => 'KwaZulu-Natal',
            ],
            [
                'name' => 'Ward 1 - Khayelitsha',
                'code' => 'CPT-W001',
                'municipality' => 'City of Cape Town',
                'province' => 'Western Cape',
            ],
            [
                'name' => 'Ward 2 - Gugulethu',
                'code' => 'CPT-W002',
                'municipality' => 'City of Cape Town',
                'province' => 'Western Cape',
            ],
        ];

        foreach ($wards as $ward) {
            Ward::create($ward);
        }

        // Create editors
        $editors = [
            [
                'name' => 'Thandi Mthembu',
                'email' => 'thandi.editor@indigenousnews.co.za',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'ward_id' => 1,
            ],
            [
                'name' => 'Sipho Ndlovu',
                'email' => 'sipho.editor@indigenousnews.co.za',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'ward_id' => 2,
            ],
            [
                'name' => 'Nomsa Khumalo',
                'email' => 'nomsa.editor@indigenousnews.co.za',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'ward_id' => 4,
            ],
        ];

        foreach ($editors as $editor) {
            User::create($editor);
        }

        // Create admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@indigenousnews.co.za',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'reputation_score' => 1000,
        ]);

        // Create sample citizen reporters
        User::create([
            'name' => 'Zanele Dlamini',
            'email' => 'zanele@example.com',
            'password' => Hash::make('password123'),
            'role' => 'citizen',
            'ward_id' => 1,
            'reputation_score' => 50,
        ]);

        User::create([
            'name' => 'Bongani Zulu',
            'email' => 'bongani@example.com',
            'password' => Hash::make('password123'),
            'role' => 'citizen',
            'ward_id' => 2,
            'reputation_score' => 30,
        ]);
    }
}
