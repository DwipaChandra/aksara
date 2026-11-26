<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        $thirtyDaysAgo = Carbon::today()->subDays(30)->toDateString();
        $visitCounts = SiteVisit::query()
            ->selectRaw('visit_date, COUNT(*) as visit_count')
            ->whereBetween('visit_date', [$thirtyDaysAgo, $today])
            ->groupBy('visit_date')
            ->pluck('visit_count', 'visit_date');

        // 1. Visitors Today & Yesterday
        $visitsToday = (int) ($visitCounts[$today] ?? 0);
        $visitsYesterday = (int) ($visitCounts[$yesterday] ?? 0);

        $percentageChange = 0;
        if ($visitsYesterday > 0) {
            $percentageChange = round((($visitsToday - $visitsYesterday) / $visitsYesterday) * 100, 1);
        } elseif ($visitsToday > 0) {
            $percentageChange = 100;
        }

        // 2. 30-day visits
        $total30DaysVisits = (int) $visitCounts->sum();

        // 3. Total Published Books
        $totalPublishedBooks = Book::where('status', 'published')->count();
        $officialBooksCount = Book::where('status', 'published')
            ->whereHas('user', fn ($q) => $q->where('role', 'admin'))
            ->count();
        $communityBooksCount = Book::where('status', 'published')
            ->whereHas('user', fn ($q) => $q->where('role', 'user'))
            ->count();

        // 4. Total Active Users
        $totalUsers = User::where('is_active', true)->count();

        // 14-day traffic dataset for SVG chart
        $chartDays = [];
        $maxVisits = 1;
        for ($i = 13; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $dateStr = $d->toDateString();
            $count = (int) ($visitCounts[$dateStr] ?? 0);
            if ($count > $maxVisits) {
                $maxVisits = $count;
            }
            $chartDays[] = [
                'date' => $d->format('d M'),
                'count' => $count,
            ];
        }

        // Top 5 Popular Books
        $popularBooks = Book::with(['user', 'category'])
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'visitsToday',
            'visitsYesterday',
            'percentageChange',
            'total30DaysVisits',
            'totalPublishedBooks',
            'officialBooksCount',
            'communityBooksCount',
            'totalUsers',
            'chartDays',
            'maxVisits',
            'popularBooks'
        ));
    }
}
