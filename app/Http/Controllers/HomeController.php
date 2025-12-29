<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SisterConcern;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $sisters = SisterConcern::all();
        $projects = Project::latest()->take(6)->get();
        // metrics for counters (demo)
        $metrics = [
            'sisters' => SisterConcern::count(),
            'years' => 70,
            'employees' => 2000,
            'industries' => 6,
        ];
        return view('home', compact('sisters','projects','metrics'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        return view('dashboard', compact('user'));
    }
}
