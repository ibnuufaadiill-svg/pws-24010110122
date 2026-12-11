<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALTIM')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '64.09', 'name' => 'Kabupaten Penajam Paser Utara']);
        City::create(['province_id' => $province->id, 'code' => '64.71', 'name' => 'Kota Balikpapan']);
        City::create(['province_id' => $province->id, 'code' => '64.72', 'name' => 'Kota Samarinda']);
        City::create(['province_id' => $province->id, 'code' => '64.74', 'name' => 'Kota Bontang']);
    }
}
