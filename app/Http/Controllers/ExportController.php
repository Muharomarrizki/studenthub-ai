<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class ExportController extends Controller
{
    /**
     * Export CV as PDF
     */
    public function exportCV()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $skills = $user->skills;
        $certificates = $user->certificates;
        $projects = $user->projects;

        $pdf = PDF::loadView('exports.cv', compact('user', 'profile', 'skills', 'certificates', 'projects'));
        return $pdf->download('CV-' . $user->name . '.pdf');
    }

    /**
     * Export portfolio data as PDF
     */
    public function exportPortfolio()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $skills = $user->skills;
        $certificates = $user->certificates;
        $projects = $user->projects;
        $assignments = $user->assignments;

        $pdf = PDF::loadView('exports.portfolio', compact('user', 'profile', 'skills', 'certificates', 'projects', 'assignments'));
        return $pdf->download('Portfolio-' . $user->name . '.pdf');
    }

    /**
     * Export academic transcript
     */
    public function exportTranscript()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $schedules = $user->schedules;
        $assignments = $user->assignments()->orderBy('deadline', 'desc')->get();

        $pdf = PDF::loadView('exports.transcript', compact('user', 'profile', 'schedules', 'assignments'));
        return $pdf->download('Transcript-' . $user->name . '.pdf');
    }
}
