<?php

namespace Database\Seeders;

use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    public function run(): void
    {
        if (Visit::count() > 50) {
            return;
        }

        $records = [];
        $devices = ['Desktop', 'Desktop', 'Mobile', 'Mobile', 'Mobile', 'Tablet'];
        $pages = ['/', '/', '/', '/projects', '/projects', '/#contact'];
        $referers = [
            'https://www.linkedin.com/',
            'https://github.com/MahmoudEbrahimmm',
            'https://google.com/',
            'Direct Traffic',
        ];

        // Seed views over the last 6 months (total ~1,250 views)
        for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
            $month = Carbon::now()->subMonths($monthOffset);
            // Growing trend from 120 up to 340 visits per month
            $count = 120 + ((5 - $monthOffset) * 45) + rand(5, 20);

            for ($i = 0; $i < $count; $i++) {
                $day = rand(1, min(28, $month->daysInMonth));
                $date = $month->copy()->setDay($day)->setHour(rand(8, 23))->setMinute(rand(0, 59));

                $records[] = [
                    'ip_address'  => '197.35.' . rand(10, 250) . '.' . rand(1, 254),
                    'user_agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'page'        => $pages[array_rand($pages)],
                    'device_type' => $devices[array_rand($devices)],
                    'referer'     => $referers[array_rand($referers)],
                    'created_at'  => $date,
                    'updated_at'  => $date,
                ];

                if (count($records) >= 200) {
                    Visit::insert($records);
                    $records = [];
                }
            }
        }

        if (!empty($records)) {
            Visit::insert($records);
        }
    }
}
