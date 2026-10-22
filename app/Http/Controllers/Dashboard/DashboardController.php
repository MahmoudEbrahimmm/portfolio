<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Tool;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $unreadContacts = 0;
        if (Auth::check() && Auth::user()) {
            $unreadContacts = Auth::user()->unreadNotifications
                ->where('data.contact_id', '!=', null)
                ->count();
        }

        $stats = [
            'users_count'      => User::count('id'),
            'projects_count'   => Project::count('id'),
            'tools_count'      => Tool::count('id'),
            'contacts_count'   => Contact::count('id'),
            'unread_contacts'  => $unreadContacts,
            'recent_contacts'  => Contact::whereDate('created_at', '>=', now()->subDays(30)->toDateString(), 'and')->count(),
            'recent_projects'  => Project::whereDate('created_at', '>=', now()->subDays(60)->toDateString(), 'and')->count(),
        ];

        // Environment & System Health Stats
        $systemHealth = [
            'php_version'        => PHP_VERSION,
            'laravel_version'    => app()->version(),
            'server_software'    => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI Server',
            'database_status'    => 'متصل (MySQL)',
            'max_upload_size'    => ini_get('upload_max_filesize') ?: '32M',
            'post_max_size'      => ini_get('post_max_size') ?: '32M',
            'memory_limit'       => ini_get('memory_limit') ?: '256M',
            'gd_enabled'         => extension_loaded('gd') ? 'مفعل (WebP + JPEG)' : 'غير مفعل',
            'cache_driver'       => config('cache.default', 'file'),
        ];

        $messages = Contact::latest('created_at')->take(6)->get();
        $projects = Project::latest('created_at')->take(6)->get();

        // ── Real Visit Analytics from `visits` table ──────────────────────
        $visitStats = [
            'total'      => Visit::count(),
            'today'      => Visit::whereDate('created_at', today())->count(),
            'this_month' => Visit::whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)->count(),
            'mobile'     => Visit::where('device_type', 'Mobile')->count(),
            'desktop'    => Visit::where('device_type', 'Desktop')->count(),
        ];

        // Monthly traffic for the last 6 months (chart labels + data)
        $monthlyVisits = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $month->translatedFormat('F'); // Arabic month name via Carbon locale
            $monthlyVisits[] = Visit::whereYear('created_at', $month->year)
                                    ->whereMonth('created_at', $month->month)
                                    ->count();
        }

        // Device breakdown percentages for doughnut chart
        $deviceData = [
            $visitStats['desktop'],
            $visitStats['mobile'],
            Visit::whereNotIn('device_type', ['Desktop', 'Mobile'])->count(),
        ];

        // Top 5 referers
        $topReferers = Visit::select('referer', DB::raw('count(*) as count'))
            ->whereNotNull('referer')
            ->where('referer', '!=', 'Direct Traffic')
            ->groupBy('referer')
            ->orderByDesc('count')
            ->limit(5)
            ->pluck('count', 'referer')
            ->toArray();

        return view('dashboard.index', compact(
            'stats',
            'systemHealth',
            'messages',
            'projects',
            'visitStats',
            'monthlyVisits',
            'monthlyLabels',
            'deviceData',
            'topReferers',
        ));
    }
}
