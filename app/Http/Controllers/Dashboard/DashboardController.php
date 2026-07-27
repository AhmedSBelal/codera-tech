<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\CustomEmail;

class DashboardController extends Controller
{

    public static function middleware(): array
    {
        return [
            
        ];
    }

    /**
     * Show the dashboard overview.
     */
    public function index()
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_DASHBOARD->value), 403);
        // Calculate statistics
        $totalUsers = User::count();
        $newUsersThisWeek = User::where('created_at', '>=', now()->startOfWeek())->count();
        
        // Email statistics (assuming you have an Email model)
        $totalEmails = 0;
        $emailsSentToday = 0;
        if (class_exists(CustomEmail::class)) {
            $totalEmails = CustomEmail::count();
            $emailsSentToday = CustomEmail::whereDate('created_at', today())->count();
        }
        
        // Template statistics (assuming you have an EmailTemplate model)
        $totalTemplates = 0;
        $activeTemplates = 0;
        if (class_exists(\App\Models\EmailTemplate::class)) {
            $totalTemplates = \App\Models\EmailTemplate::count();
            $activeTemplates = \App\Models\EmailTemplate::where('is_active', true)->count();
        }
        
        // Mock data for pending tasks and completed today
        $pendingTasks = 0;
        $completedToday = 0;
        
        // Recent users (last 5)
        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();
        
        // Generate sample visitors data for the chart
        $visitorsData = $this->generateVisitorsData();
        
        // Active users percentage (mock data - replace with real analytics)
        $activeUsersPercentage = 78;
        
        return view('dashboard.index', compact(
            'totalUsers',
            'newUsersThisWeek',
            'totalEmails',
            'emailsSentToday',
            'totalTemplates',
            'activeTemplates',
            'pendingTasks',
            'completedToday',
            'recentUsers',
            'visitorsData',
            'activeUsersPercentage'
        ));
    }

    /**
     * Generate sample visitors data for charts.
     * Replace this with real analytics data from your preferred service.
     */
    private function generateVisitorsData()
    {
        $data = [];
        $baseValue = 1000;
        
        // Generate 30 days of sample data
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $value = $baseValue + rand(-200, 400);
            $data[] = $value;
        }
        
        return $data;
    }

    /**
     * Get dashboard stats via AJAX.
     */
    public function getStats()
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'new_this_week' => User::where('created_at', '>=', now()->startOfWeek())->count(),
                'active' => User::whereNotNull('email_verified_at')->count(),
            ],
            'emails' => [
                'total' => 0,
                'sent_today' => 0,
                'pending' => 0,
            ],
            'templates' => [
                'total' => 0,
                'active' => 0,
            ],
        ];

        // Add email stats if Email model exists
        if (class_exists(\App\Models\CustomEmail::class)) {
            $stats['emails'] = [
                'total' => \App\Models\CustomEmail::count(),
                'sent_today' => \App\Models\CustomEmail::whereDate('created_at', today())->count(),
                'pending' => \App\Models\CustomEmail::where('status', 'pending')->count(),
            ];
        }

        // Add template stats if EmailTemplate model exists
        if (class_exists(\App\Models\EmailTemplate::class)) {
            $stats['templates'] = [
                'total' => \App\Models\EmailTemplate::count(),
                'active' => \App\Models\EmailTemplate::where('is_active', true)->count(),
            ];
        }

        return response()->json($stats);
    }

    /**
     * Get chart data for visitors.
     */
    public function getVisitorsChart()
    {
        // This should be replaced with real analytics data
        $data = $this->generateVisitorsData();
        
        return response()->json([
            'data' => $data,
            'labels' => collect(range(29, 0))->map(function ($days) {
                return now()->subDays($days)->format('Y-m-d');
            })->toArray()
        ]);
    }

    /**
     * Get recent activity for dashboard.
     */
    public function getRecentActivity()
    {
        $recentUsers = User::with('roles')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'user_registered',
                    'message' => __(':name registered', ['name' => $user->name]),
                    'time' => $user->created_at->diffForHumans(),
                    'user' => [
                        'name' => $user->name,
                        'email' => $user->email,
                        'avatar' => $user->profile_photo_url ?? null,
                    ],
                ];
            });

        return response()->json($recentUsers);
    }

}
