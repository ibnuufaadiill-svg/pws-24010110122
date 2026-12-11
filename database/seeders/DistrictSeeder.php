<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $city = City::where('code', '64.09')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '64.09.01', 'name' => 'Penajam']);
        District::create(['city_id' => $city->id, 'code' => '64.09.02', 'name' => 'Waru']);
        $city = City::where('code', '64.71')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '64.71.01', 'name' => 'Balikpapan Timur']);
        District::create(['city_id' => $city->id, 'code' => '64.71.02', 'name' => 'Balikpapan Barat']);
        $city = City::where('code', '64.72')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '64.72.01', 'name' => 'Palaran']);
        District::create(['city_id' => $city->id, 'code' => '64.72.02', 'name' => 'Samarinda Seberang']);
        $city = City::where('code', '64.74')->firstOrFail();
        District::create(['city_id' => $city->id, 'code' => '64.74.01', 'name' => 'Bontang Utara']);
        District::create(['city_id' => $city->id, 'code' => '64.74.02', 'name' => 'Bontang Selatan']);
    }
}
