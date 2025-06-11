<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::insert([
            [
                'question' => 'Who can donate blood?',
                'answer' => 'Generally, healthy individuals between the ages of 18 and 65 (varies by country) can donate blood. Donors must meet a minimum weight requirement of 50 kg (110 lbs) and pass a basic health screening, ensuring they have no infections, anemia, or recent surgeries.'
            ],
            [
                'question' => 'How often can I donate blood?',
                'answer' => 'The frequency of blood donation depends on the type of donation. Whole blood can be donated every 90 days (about 12 weeks), while platelet donation can be done every 7 days, up to 24 times a year. Plasma donation is allowed every 28 days, up to 13 times a year.'
            ],
            [
                'question' => 'Is blood donation safe?',
                'answer' => 'Yes, donating blood is completely safe. The process is conducted using sterile, disposable equipment, which eliminates the risk of infections. Medical professionals oversee the donation to ensure the donor’s well-being throughout the procedure.'
            ],
            [
                'question' => 'How long does blood donation take?',
                'answer' => 'The actual blood donation takes about 10–15 minutes, but the entire process, including registration, a quick health screening, and rest time after donation, takes approximately 45–60 minutes.'
            ],
            [
                'question' => 'What should I do before and after donating blood?',
                'answer' => 'Before donating, it is important to drink plenty of water, eat a light, healthy meal (avoiding fatty foods), and get enough sleep. After donating, donors should rest for 10–15 minutes, stay hydrated, and avoid heavy exercise for the next 24 hours to ensure a smooth recovery.'
            ],
            [
                'question' => 'Can I donate blood if I have a medical condition?',
                'answer' => 'It depends on the condition. Certain medical conditions like diabetes or high blood pressure may not prevent you from donating, as long as they are under control. Conditions like active infections, hepatitis, or recent surgery may disqualify you from donating blood.'
            ],
        ]);
    }
}
