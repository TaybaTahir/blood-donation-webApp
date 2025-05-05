<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['city' => 'Abbottabad', 'latitude' => 34.1437, 'longitude' => 73.2139],
            ['city' => 'Ahmadpur East', 'latitude' => 29.1436, 'longitude' => 71.2572],
            ['city' => 'Attock', 'latitude' => 33.7695, 'longitude' => 72.3611],
            ['city' => 'Bahawalnagar', 'latitude' => 30.0395, 'longitude' => 73.2554],
            ['city' => 'Bahawalpur', 'latitude' => 29.3575, 'longitude' => 71.6785],
            ['city' => 'Bannu', 'latitude' => 32.9981, 'longitude' => 70.5992],
            ['city' => 'Battagram', 'latitude' => 35.2497, 'longitude' => 73.2497],
            ['city' => 'Bhakkar', 'latitude' => 31.6122, 'longitude' => 72.6743],
            ['city' => 'Bhalwal', 'latitude' => 32.0833, 'longitude' => 72.6167],
            ['city' => 'Burewala', 'latitude' => 30.1500, 'longitude' => 72.6700],
            ['city' => 'Chakwal', 'latitude' => 32.9329, 'longitude' => 72.8539],
            ['city' => 'Chaman', 'latitude' => 30.9177, 'longitude' => 66.4526],
            ['city' => 'Charsadda', 'latitude' => 34.1482, 'longitude' => 71.7406],
            ['city' => 'Chiniot', 'latitude' => 31.7219, 'longitude' => 72.9800],
            ['city' => 'Dadu', 'latitude' => 26.6552, 'longitude' => 67.7701],
            ['city' => 'Daska', 'latitude' => 32.0833, 'longitude' => 74.3667],
            ['city' => 'Dera Ghazi Khan', 'latitude' => 30.0333, 'longitude' => 70.6333],
            ['city' => 'Dera Ismail Khan', 'latitude' => 31.8311, 'longitude' => 70.9000],
            ['city' => 'Faisalabad', 'latitude' => 31.5204, 'longitude' => 73.6833],
            ['city' => 'Gojra', 'latitude' => 31.0833, 'longitude' => 72.6500],
            ['city' => 'Gujranwala', 'latitude' => 32.0833, 'longitude' => 74.1833],
            ['city' => 'Gujrat', 'latitude' => 32.0833, 'longitude' => 74.1833],
            ['city' => 'Gwadar', 'latitude' => 25.1250, 'longitude' => 62.1542],
            ['city' => 'Hafizabad', 'latitude' => 32.0781, 'longitude' => 73.6861],
            ['city' => 'Hangu', 'latitude' => 33.5100, 'longitude' => 71.0500],
            ['city' => 'Haripur', 'latitude' => 33.9972, 'longitude' => 73.2892],
            ['city' => 'Hyderabad', 'latitude' => 25.3960, 'longitude' => 68.3578],
            ['city' => 'Islamabad', 'latitude' => 33.6844, 'longitude' => 73.0479],
            ['city' => 'Jacobabad', 'latitude' => 28.2819, 'longitude' => 68.4382],
            ['city' => 'Jaranwala', 'latitude' => 31.3454, 'longitude' => 73.4298],
            ['city' => 'Jhang', 'latitude' => 31.2833, 'longitude' => 72.6667],
            ['city' => 'Jhelum', 'latitude' => 32.9333, 'longitude' => 73.7333],
            ['city' => 'Kamoke', 'latitude' => 31.9765, 'longitude' => 74.2220],
            ['city' => 'Karachi', 'latitude' => 24.8607, 'longitude' => 67.0011],
            ['city' => 'Kasur', 'latitude' => 31.1167, 'longitude' => 74.4500],
            ['city' => 'Khanewal', 'latitude' => 30.2864, 'longitude' => 71.9320],
            ['city' => 'Khanpur', 'latitude' => 28.6500, 'longitude' => 70.6500],
            ['city' => 'Khairpur', 'latitude' => 27.5300, 'longitude' => 68.7400],
            ['city' => 'Khushab', 'latitude' => 32.0833, 'longitude' => 72.3400],
            ['city' => 'Kohat', 'latitude' => 33.6000, 'longitude' => 71.4400],
            ['city' => 'Kotli', 'latitude' => 33.5167, 'longitude' => 73.9167],
            ['city' => 'Lahore', 'latitude' => 31.5497, 'longitude' => 74.3436],
            ['city' => 'Larkana', 'latitude' => 27.5600, 'longitude' => 68.2100],
            ['city' => 'Layyah', 'latitude' => 31.1042, 'longitude' => 70.9328],
            ['city' => 'Lodhran', 'latitude' => 29.1400, 'longitude' => 71.6300],
            ['city' => 'Mandi Bahauddin', 'latitude' => 32.0833, 'longitude' => 73.4800],
            ['city' => 'Mansehra', 'latitude' => 34.3494, 'longitude' => 73.2432],
            ['city' => 'Mardan', 'latitude' => 34.1950, 'longitude' => 72.0595],
            ['city' => 'Mingora', 'latitude' => 35.1564, 'longitude' => 72.5691],
            ['city' => 'Mirpur', 'latitude' => 33.1167, 'longitude' => 73.5833],
            ['city' => 'Mirpur Khas', 'latitude' => 25.5250, 'longitude' => 69.0100],
            ['city' => 'Multan', 'latitude' => 30.1575, 'longitude' => 71.5249],
            ['city' => 'Muzaffargarh', 'latitude' => 30.0800, 'longitude' => 71.1925],
            ['city' => 'Muzaffarabad', 'latitude' => 34.3737, 'longitude' => 73.4718],
            ['city' => 'Nawabshah', 'latitude' => 26.2472, 'longitude' => 68.4144],
            ['city' => 'Nowshera', 'latitude' => 33.9950, 'longitude' => 71.9736],
            ['city' => 'Okara', 'latitude' => 30.8104, 'longitude' => 73.4470],
            ['city' => 'Pakpattan', 'latitude' => 30.3378, 'longitude' => 73.2687],
            ['city' => 'Peshawar', 'latitude' => 34.0151, 'longitude' => 71.5249],
            ['city' => 'Quetta', 'latitude' => 30.1798, 'longitude' => 66.9750],
            ['city' => 'Rahim Yar Khan', 'latitude' => 28.4186, 'longitude' => 70.2892],
            ['city' => 'Rawalpindi', 'latitude' => 33.6844, 'longitude' => 73.0479],
            ['city' => 'Sadiqabad', 'latitude' => 28.2100, 'longitude' => 69.2050],
            ['city' => 'Sahiwal', 'latitude' => 32.0833, 'longitude' => 72.6667],
            ['city' => 'Sargodha', 'latitude' => 32.0833, 'longitude' => 72.6667],
            ['city' => 'Sheikhupura', 'latitude' => 31.7136, 'longitude' => 73.9781],
            ['city' => 'Shikarpur', 'latitude' => 27.9600, 'longitude' => 68.6380],
            ['city' => 'Sialkot', 'latitude' => 32.0833, 'longitude' => 74.1833],
            ['city' => 'Sukkur', 'latitude' => 27.7120, 'longitude' => 68.8537],
            ['city' => 'Swabi', 'latitude' => 34.1187, 'longitude' => 72.5552],
            ['city' => 'Swat', 'latitude' => 35.2250, 'longitude' => 72.4681],
            ['city' => 'Tando Adam', 'latitude' => 25.5023, 'longitude' => 68.4479],
            ['city' => 'Tando Allahyar', 'latitude' => 25.2667, 'longitude' => 68.5833],
            ['city' => 'Toba Tek Singh', 'latitude' => 31.6310, 'longitude' => 72.5036],
            ['city' => 'Vehari', 'latitude' => 30.0333, 'longitude' => 72.2833],
            ['city' => 'Wah Cantt', 'latitude' => 33.7406, 'longitude' => 72.7880],
            ['city' => 'Zhob', 'latitude' => 30.0800, 'longitude' => 68.5750],
            ['city' => 'Ziarat', 'latitude' => 30.3817, 'longitude' => 66.3258],
        ];

        foreach ($cities as $city) {
            Location::create($city);
        }
    }
}
