<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Report;

class AppController extends Controller
{
    public function dashboard()
    {
        $totalSessions = Session::count();
        $totalReports = Report::count();
        $completedReports = Report::whereIn('status', ['finalized', 'signed'])->count();
        $pendingReview = Report::where('status', 'draft')->count();
        $generating = Report::where('status', 'generating')->count();

        $recentSessions = Session::with('reports')
            ->orderByDesc('session_date')
            ->limit(6)
            ->get();

        $reportsByType = Report::selectRaw('report_type, count(*) as count')
            ->groupBy('report_type')
            ->pluck('count', 'report_type');

        $sessionsByType = Session::selectRaw('session_type, count(*) as count')
            ->groupBy('session_type')
            ->pluck('count', 'session_type');

        $riskDistribution = Report::whereNotNull('risk_level')
            ->selectRaw('risk_level, count(*) as count')
            ->groupBy('risk_level')
            ->pluck('count', 'risk_level');

        return view('dashboard', compact(
            'totalSessions', 'totalReports', 'completedReports', 'pendingReview',
            'generating', 'recentSessions', 'reportsByType', 'sessionsByType', 'riskDistribution'
        ));
    }

    public function sessions()
    {
        $sessions = Session::with('reports')
            ->orderByDesc('session_date')
            ->get();

        return view('sessions', compact('sessions'));
    }

    public function session(Session $session)
    {
        $session->load('reports');
        return view('session-detail', compact('session'));
    }

    public function reports()
    {
        $reports = Report::with('session')
            ->orderByDesc('created_at')
            ->get();

        return view('reports', compact('reports'));
    }

    public function report(Report $report)
    {
        $report->load('session');
        return view('report-detail', compact('report'));
    }

    public function newSession()
    {
        return view('new-session');
    }
}
