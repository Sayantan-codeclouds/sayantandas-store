<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        Setting::set('membership_price', '299.00');
        Setting::set('membership_currency', 'INR');
        Setting::set('membership_duration_days', '30');
    }
}
