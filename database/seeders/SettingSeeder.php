<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('settings')->insert(
            [
                'id' => 1,
                'email' => 'admin@example.com',
                'currency_id' => 1,
                'client_id' => 1,
                'sms_gateway' => 1,
                'point_to_amount_rate' => 1,
                'is_invoice_footer' => 0,
                'invoice_footer' => null,
                'warehouse_id' => null,
                'CompanyName' => 'Steelwork Traders',
                'CompanyPhone' => '+92 300 1234567',
                'CompanyAdress' => 'Plot 12, Industrial Area, Lahore, Punjab, Pakistan',
                'footer' => '© 2026 G-TechX. All rights reserved.',
                'developed_by' => 'G-TechX',
                'logo' => 'logo.png',
                'app_name' => 'Steelwork',
                'page_title_suffix' => '',
                'favicon' => 'favicon.ico',
                'default_language' => 'en',
                'quotation_with_stock' => 1,
                'show_language' => 1,
                'default_tax' => 0,
            ]

        );
    }
}
