<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Season;

class SeasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seasons = ['春', '夏', '秋', '冬'];

        foreach ($seasons as $season) {
            Season::create(['name' => $season]);
        }
    }
}
