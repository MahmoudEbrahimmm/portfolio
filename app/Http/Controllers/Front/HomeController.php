<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Tool;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Record real visit
        Visit::record('/');

        $tools = Cache::remember('home_tools', 3600, function () {
            return Tool::all();
        });

        $projects = Cache::remember('home_projects', 3600, function () {
            return Project::latest('created_at')->get();
        });

        return view('home', compact('tools', 'projects'));
    }

    public function projects()
    {
        // Record visit to all-projects page
        Visit::record('/projects');

        $projects = Project::latest('created_at')->paginate(9);
        return view('allprojects', compact('projects'));
    }
}
