<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = $this->getDashboardStats($user);
        $recentUrls = $this->getRecentShortUrls($user);

        return view('dashboard.index', compact('stats', 'recentUrls'));
    }

    private function getDashboardStats($user): array
    {
        $baseQuery = ShortUrl::query();
        
        if ($user->isSuperAdmin()) {
            // SuperAdmin sees all
        } elseif ($user->isAdmin()) {
            $baseQuery->where('company_id', $user->company_id);
        } else {
            $baseQuery->where('user_id', $user->id);
        }

        return [
            'total_urls' => $baseQuery->count(),
            'total_clicks' => $baseQuery->sum('clicks'),
            'active_urls' => (clone $baseQuery)->active()->count(),
            'today_clicks' => (clone $baseQuery)->whereDate('created_at', today())->sum('clicks'),
        ];
    }

    private function getRecentShortUrls($user)
    {
        $query = ShortUrl::with(['user', 'company']);
        
        if ($user->isSuperAdmin()) {
            // SuperAdmin sees all URLs
        } elseif ($user->isAdmin()) {
            $query->where('company_id', $user->company_id);
        } else {
            $query->where('user_id', $user->id);
        }
        
        return $query->latest()->limit(10)->get();
    }
}
