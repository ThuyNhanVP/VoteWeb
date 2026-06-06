<?php

namespace App\Services;

use App\Models\Voter;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;

class DashboardService
{
    /**
     * Lấy thống kê dashboard.
     */
    public function getStatistics(): array
    {
        return [
            'total_voters' => Voter::count(),
            'active_voters' => Voter::where('status', 'active')->count(),
            'total_candidates' => Candidate::count(),
            'total_elections' => Election::count(),
            'open_elections' => Election::where('status', 'open')->count(),
            'total_votes' => Vote::count(),
        ];
    }

    /**
     * Lấy dữ liệu cho chart kết quả bầu cử.
     */
    public function getElectionResultsChart(Election $election): array
    {
        $candidates = $election->candidates;
        $labels = [];
        $data = [];

        foreach ($candidates as $candidate) {
            $voteCount = Vote::where('election_id', $election->id)
                ->where('candidate_id', $candidate->id)
                ->count();

            $labels[] = $candidate->full_name;
            $data[] = $voteCount;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Lấy dữ liệu cho chart tỷ lệ tham gia.
     */
    public function getParticipationChart(): array
    {
        $elections = Election::where('status', 'closed')->get();
        $labels = [];
        $data = [];

        foreach ($elections as $election) {
            $totalVoters = Voter::count();
            $totalVotes = Vote::where('election_id', $election->id)->count();
            $rate = $totalVoters > 0 ? ($totalVotes / $totalVoters) * 100 : 0;

            $labels[] = $election->title;
            $data[] = round($rate, 2);
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Lấy dữ liệu cho chart thống kê theo ngày.
     */
    public function getDailyStatisticsChart(Election $election, int $days = 7): array
    {
        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $label = $date->format('Y-m-d');
            $count = Vote::where('election_id', $election->id)
                ->whereDate('voted_at', $date)
                ->count();

            $labels[] = $label;
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Lấy top 5 ứng viên được bầu nhiều nhất.
     */
    public function getTopCandidates(int $limit = 5): array
    {
        $candidates = Candidate::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->limit($limit)
            ->get();

        $results = [];
        foreach ($candidates as $candidate) {
            $results[] = [
                'name' => $candidate->full_name,
                'votes' => $candidate->votes_count,
            ];
        }

        return $results;
    }

    /**
     * Lấy tổng phiếu bầu theo ngày.
     */
    public function getTotalVotesByDay(): array
    {
        $votes = Vote::selectRaw('DATE(voted_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $results = [];
        foreach ($votes as $vote) {
            $results[] = [
                'date' => $vote->date,
                'votes' => $vote->count,
            ];
        }

        return $results;
    }
}