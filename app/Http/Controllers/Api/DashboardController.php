<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function index(Request $request)
    {
        return $this->stats($request);
    }

    /**
     * Get dashboard statistics
     */
    public function stats(Request $request)
    {
        // Mock data for now - will implement real statistics later
        $stats = [
            'total_employees' => 150,
            'present_today' => 142,
            'on_leave' => 8,
            'pending_leave_requests' => 5,
            'total_departments' => 8,
            'attendance_rate' => 94.7,
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get dashboard charts data
     */
    public function charts(Request $request)
    {
        // Mock chart data
        $charts = [
            'attendance_trend' => [
                'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                'data' => [95, 94, 96, 93, 97]
            ],
            'leave_requests' => [
                'approved' => 45,
                'pending' => 12,
                'rejected' => 3
            ],
            'department_wise_attendance' => [
                'labels' => ['IT', 'HR', 'Finance', 'Sales'],
                'data' => [98, 94, 96, 92]
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $charts
        ]);
    }

    /**
     * Get recent activities
     */
    public function activities(Request $request)
    {
        // Mock data for now
        $activities = [
            [
                'id' => 1,
                'type' => 'leave_request',
                'message' => 'John Doe requested 3 days annual leave',
                'created_at' => now()->subMinutes(15),
            ],
            [
                'id' => 2,
                'type' => 'new_employee',
                'message' => 'Sarah Wilson joined IT Department',
                'created_at' => now()->subHours(2),
            ],
            [
                'id' => 3,
                'type' => 'attendance',
                'message' => '5 employees marked late today',
                'created_at' => now()->subHours(4),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $activities
        ]);
    }
}