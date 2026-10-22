<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'page',
        'device_type',
        'referer',
    ];

    /**
     * Helper to safely record a visit with user-agent detection
     */
    public static function record(string $page = '/'): void
    {
        try {
            $ua = request()->userAgent() ?? '';
            $isMobile = preg_match('/(android|iphone|ipad|ipod|mobile|phone)/i', $ua);
            $device = $isMobile ? 'Mobile' : 'Desktop';

            static::create([
                'ip_address'  => request()->ip(),
                'user_agent'  => substr($ua, 0, 500),
                'page'        => $page,
                'device_type' => $device,
                'referer'     => substr(request()->headers->get('referer', ''), 0, 250),
            ]);
        } catch (\Throwable $e) {
            // Silently avoid breaking the app if DB issue occurs
        }
    }
}
