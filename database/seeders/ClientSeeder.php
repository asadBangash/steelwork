<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('clients')->insert([
            'id' => 1,
            'name' => 'walk-in-customer',
            'code' => 1,
            'email' => 'walk-in-customer@example.com',
            'country' => 'Pakistan',
            'city' => 'Lahore',
            'phone' => '+92 300 0000000',
            'adresse' => 'Walk-in customer',
            'tax_number' => null,
            'is_royalty_eligible' => 1,
            'points' => 0,
        ]);
    }
}
