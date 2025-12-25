<?php

namespace Database\Seeders;

use App\Models\VotingSetting;
use Illuminate\Database\Seeder;

class VotingSettingSeeder extends Seeder
{
    public function run(): void
    {
        VotingSetting::create([
            'is_active' => false,
            'start_at' => null,
            'end_at' => null,
        ]);
    }
}