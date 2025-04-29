<?php

namespace Database\Seeders;

use App\Models\BloodType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class BloodTypeSeeder extends Seeder
{
    public function run(): void
    {
        BloodType::insert([
            [
                'type' => 'A+',
                'image' => 'Group a.png',
                'info' => json_encode([
                    'Second most common blood type (after O+)',
                    'Found in about 30-35% of the global population',
                    'Can receive blood from A+, A-, O+, and O-',
                    'Can donate blood to A+ and AB+'
                ]),
            ],
            [
                'type' => 'B+',
                'image' => 'Group b.png',
                'info' => json_encode([
                    'Third most common blood type globally',
                    'Can receive blood from B+, B-, O+, and O-',
                    'Can donate blood to B+ and AB+'
                ]),
            ],
            [
                'type' => 'O+',
                'image' => 'Group o.png',
                'info' => json_encode([
                    'Most common blood type worldwide',
                    'Can receive blood from O+ and O-',
                    'Can donate blood to all positive blood types (A+, B+, AB+, O+)'
                ]),
            ],
            [
                'type' => 'AB+',
                'image' => 'Group ab.png',
                'info' => json_encode([
                    'Known as the universal plasma donor',
                    'Can receive blood from all blood types',
                    'Can donate blood to AB+ only'
                ]),
            ],
            [
                'type' => 'A-',
                'image' => 'Group a-.png',
                'info' => json_encode([
                    'Rare blood type',
                    'Can receive blood from A- and O-',
                    'Can donate blood to A-, A+, AB-, AB+'
                ]),
            ],
            [
                'type' => 'B-',
                'image' => 'Group b-.png',
                'info' => json_encode([
                    'Rare blood type',
                    'Can receive blood from B- and O-',
                    'Can donate blood to B-, B+, AB-, AB+'
                ]),
            ],
            [
                'type' => 'O-',
                'image' => 'Group o-.png',
                'info' => json_encode([
                    'Universal blood donor',
                    'Can donate to all blood types',
                    'Can receive blood from O- only'
                ]),
            ],
            [
                'type' => 'AB-',
                'image' => 'Group ab-.png',
                'info' => json_encode([
                    'Rarest blood type (less than 1% of population)',
                    'Can receive from AB-, A-, B-, and O-',
                    'Can donate to AB- and AB+'
                ]),
            ]
        ]);
    }
}
