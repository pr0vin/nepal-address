<?php

namespace Paradox\NepalAddress\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Paradox\NepalAddress\Models\Province;
use Paradox\NepalAddress\Models\District;
use Paradox\NepalAddress\Models\Municipality;

class NepalAddressSeeder extends Seeder
{
    public function run(): void
    {
        $records = require __DIR__.'/data/municipalities.php';
        DB::transaction(function () use ($records) {
            foreach ($records as $record) {
                $province = Province::firstOrCreate(['name' => $record['province']]);
                $district = District::firstOrCreate(['province_id' => $province->id, 'name' => $record['district']]);
                Municipality::updateOrCreate(
                    ['district_id' => $district->id, 'name' => $record['municipality']],
                    ['type' => $record['type'], 'total_ward_number' => $record['total_ward_number']]
                );
            }
        });
    }
}
