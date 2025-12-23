<?php

namespace Database\Seeders;
use App\Models\DemandeStage;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemandeStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DemandeStage::factory()->count(20)->create();
    }
}
