<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Hiển thị dashboard.
     */
    public function index()
    {
        $statistics = $this->dashboardService->getStatistics();
        $topCandidates = $this->dashboardService->getTopCandidates();
        $dailyVotes = $this->dashboardService->getTotalVotesByDay();

        return view('admin.dashboard', compact('statistics', 'topCandidates', 'dailyVotes'));
    }
}