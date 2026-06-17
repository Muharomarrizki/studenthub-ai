<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    /**
     * Display portfolio overview
     */
public function index()
{
    $skills = Skill::where('user_id', Auth::id())->get();

    $certificates = Certificate::where('user_id', Auth::id())->get();

    $projects = Project::where('user_id', Auth::id())->get();

    $profile = Profile::where('user_id', Auth::id())->first();

    return view('portfolio.index', compact(
        'skills',
        'certificates',
        'projects',
        'profile'
    ));
}
}
