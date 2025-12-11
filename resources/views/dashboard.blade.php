@extends('app')

@section('page-title', 'Dashboard')

@section('content')
    <!-- Enhanced KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Employees -->
        <div
            class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white card-hover transform transition-transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Employees</p>
                    <p class="text-3xl font-bold">{{ $totalEmployees ?? 156 }}</p>
                    <p class="text-blue-200 text-xs mt-1 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i>+12% from last month
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-blue-200">Active: {{ $activeEmployees ?? 148 }}</span>
                <span class="text-blue-200">New: {{ $newEmployees ?? 8 }}</span>
            </div>
        </div>

        <!-- Departments -->
        <div
            class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white card-hover transform transition-transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Departments</p>
                    <p class="text-3xl font-bold">{{ $totalDepartments ?? 12 }}</p>
                    <p class="text-green-200 text-xs mt-1 flex items-center">
                        <i class="fas fa-plus mr-1"></i>+2 this quarter
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-building text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-green-200">Largest: IT ({{ $largestDept ?? 45 }})</span>
                <span class="text-green-200">Avg: {{ $avgDeptSize ?? 13 }}</span>
            </div>
        </div>

        <!-- Monthly Payroll -->
        <div
            class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl p-6 text-white card-hover transform transition-transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Monthly Payroll</p>
                    <p class="text-3xl font-bold">${{ number_format($monthlyPayroll ?? 847650, 0) }}</p>
                    <p class="text-orange-200 text-xs mt-1 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i>+8.5% from last month
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-orange-200">Processed: 100%</span>
                <span class="text-orange-200">Bonuses: ${{ number_format($bonuses ?? 45200, 0) }}</span>
            </div>
        </div>

        <!-- Present Today -->
        <div
            class="bg-gradient-to-br from-pink-500 to-purple-600 rounded-xl p-6 text-white card-hover transform transition-transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Present Today</p>
                    <p class="text-3xl font-bold">{{ $presentToday ?? 143 }}</p>
                    <p class="text-purple-200 text-xs mt-1 flex items-center">
                        <i class="fas fa-check mr-1"></i>94.7% attendance rate
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-purple-200">On Time: {{ $onTime ?? 128 }}</span>
                <span class="text-purple-200">Late: {{ $late ?? 15 }}</span>
            </div>
        </div>
    </div>

    <!-- Main Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Attendance Overview -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-chart-line text-indigo-500 mr-2"></i>
                    Attendance Overview
                </h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-full font-medium">7 Days</button>
                    <button class="px-3 py-1 text-xs text-gray-500 hover:bg-gray-100 rounded-full">30 Days</button>
                </div>
            </div>
            <div class="relative h-72">
                <canvas id="attendanceChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900">96%</p>
                    <p class="text-xs text-gray-500">This Week</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-600">94%</p>
                    <p class="text-xs text-gray-500">This Month</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-blue-600">15</p>
                    <p class="text-xs text-gray-500">Avg Late/Week</p>
                </div>
            </div>
        </div>

        <!-- Leave Distribution -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-chart-pie text-green-500 mr-2"></i>
                    Leave Distribution
                </h3>
                <button class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="leaveChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between p-2 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Annual Leave</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900">45%</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Sick Leave</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900">25%</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-yellow-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Emergency</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900">20%</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-purple-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Maternity</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900">10%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Analytics Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Weekly Attendance Trend -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Weekly Attendance</p>
                    <p class="text-2xl font-bold text-gray-900">96%</p>
                </div>
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-arrow-up text-green-600"></i>
                </div>
            </div>
            <div class="h-16 mb-3">
                <canvas id="attendanceTrendChart"></canvas>
            </div>
            <div class="flex justify-between text-xs text-gray-500">
                <span>Goal: 95%</span>
                <span class="text-green-600 font-medium">+1.5%</span>
            </div>
        </div>

        <!-- Employee Performance -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Performance Score</p>
                    <p class="text-2xl font-bold text-gray-900">8.7<span class="text-base text-gray-500">/10</span></p>
                </div>
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-chart-line text-blue-600"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Excellent (9-10)</span>
                    <span class="text-xs font-medium text-gray-900">45%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full transition-all duration-500" style="width: 45%"></div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Good (7-8.9)</span>
                    <span class="text-xs font-medium text-gray-900">35%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-500" style="width: 35%"></div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Average (5-6.9)</span>
                    <span class="text-xs font-medium text-gray-900">20%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-yellow-500 h-2 rounded-full transition-all duration-500" style="width: 20%"></div>
                </div>
            </div>
        </div>

        <!-- Leave Requests -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pending Requests</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingRequests ?? 12 }}</p>
                </div>
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">This Week</span>
                    <span class="text-xs font-medium text-green-600">-15% less</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Approved Today</span>
                    <span class="text-xs font-medium text-gray-900">8</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Avg. Process Time</span>
                    <span class="text-xs font-medium text-blue-600">2.3 days</span>
                </div>
            </div>
        </div>

        <!-- Payroll Summary -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">This Month</p>
                    <p class="text-2xl font-bold text-gray-900">
                        ${{ number_format($thisMonthPayroll ?? 847650, 0, '.', ',') }}</p>
                </div>
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-wallet text-purple-600"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Processing Status</span>
                    <span class="text-xs font-medium text-green-600">100% Complete</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Employees Paid</span>
                    <span class="text-xs font-medium text-gray-900">156/156</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">vs Last Month</span>
                    <span class="text-xs font-medium text-green-600">+8.5%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Analytics & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Department Performance -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-building text-purple-500 mr-2"></i>
                    Employees by Department
                </h3>
                <div class="flex items-center space-x-2">
                    <button class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-external-link-alt"></i>
                    </button>
                    <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-full">Total: 156</span>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="departmentChart"></canvas>
            </div>
            <div class="mt-6 grid grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                <div class="text-center">
                    <p class="text-lg font-bold text-blue-600">IT</p>
                    <p class="text-xs text-gray-500">Largest Dept</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-green-600">95%</p>
                    <p class="text-xs text-gray-500">Avg Satisfaction</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-purple-600">13</p>
                    <p class="text-xs text-gray-500">Avg per Dept</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clock text-indigo-500 mr-2"></i>
                    Recent Activity
                </h3>
                <button class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View All</button>
            </div>
            <div class="space-y-4">
                <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">New employee joined</p>
                        <p class="text-xs text-gray-500">Sarah Johnson joined IT Department</p>
                        <p class="text-xs text-gray-400 mt-1">2 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Leave approved</p>
                        <p class="text-xs text-gray-500">Michael Chen's vacation request approved</p>
                        <p class="text-xs text-gray-400 mt-1">4 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-yellow-50 rounded-lg">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-dollar-sign text-yellow-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Payroll processed</p>
                        <p class="text-xs text-gray-500">Monthly payroll completed successfully</p>
                        <p class="text-xs text-gray-400 mt-1">1 day ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-lg">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-line text-purple-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Performance review</p>
                        <p class="text-xs text-gray-500">Q3 reviews completed for Marketing</p>
                        <p class="text-xs text-gray-400 mt-1">2 days ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-red-50 rounded-lg">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Attendance alert</p>
                        <p class="text-xs text-gray-500">3 employees with low attendance</p>
                        <p class="text-xs text-gray-400 mt-1">3 days ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Growth & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Monthly Growth -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-chart-area text-green-500 mr-2"></i>
                    Monthly Growth Trends
                </h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-medium">6 Months</button>
                    <button class="px-3 py-1 text-xs text-gray-500 hover:bg-gray-100 rounded-full">1 Year</button>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="growthChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                <div class="text-center">
                    <p class="text-lg font-bold text-blue-600">+12</p>
                    <p class="text-xs text-gray-500">New Hires This Month</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-green-600">8.5%</p>
                    <p class="text-xs text-gray-500">Revenue Growth</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                    Quick Actions
                </h3>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <button
                    class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                    <div class="text-center">
                        <i class="fas fa-user-plus text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Add Employee</p>
                    </div>
                </button>

                <button
                    class="p-4 bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                    <div class="text-center">
                        <i class="fas fa-file-invoice-dollar text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Process Payroll</p>
                    </div>
                </button>

                <button
                    class="p-4 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                    <div class="text-center">
                        <i class="fas fa-chart-bar text-2xl mb-2"></i>
                        <p class="text-sm font-medium">View Reports</p>
                    </div>
                </button>

                <button
                    class="p-4 bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                    <div class="text-center">
                        <i class="fas fa-cog text-2xl mb-2"></i>
                        <p class="text-sm font-medium">Settings</p>
                    </div>
                </button>
            </div>

            <!-- Statistics -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-lg font-bold text-gray-900">23</p>
                        <p class="text-xs text-gray-500">Tasks Today</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-lg font-bold text-indigo-600">5</p>
                        <p class="text-xs text-gray-500">Urgent Items</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Ensure all scripts load before initializing charts
        window.addEventListener('load', function() {
            console.log('🔄 Window loaded, checking Chart.js...');

            if (typeof Chart === 'undefined') {
                console.error('❌ Chart.js not loaded - trying to load manually');
                loadChartJS();
                return;
            }

            console.log('✅ Chart.js detected, initializing charts...');
            initializeCharts();
        });

        function loadChartJS() {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js';
            script.onload = function() {
                console.log('✅ Chart.js loaded manually, initializing charts...');
                setTimeout(initializeCharts, 100);
            };
            script.onerror = function() {
                console.error('❌ Failed to load Chart.js manually');
            };
            document.head.appendChild(script);
        }

        function initializeCharts() {
            if (typeof Chart === 'undefined') {
                console.error('❌ Chart.js still not available');
                return;
            }

            console.log('🎨 Starting chart initialization...');

            // Set defaults
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#6b7280';

            // Attendance Chart
            const attendanceCtx = document.getElementById('attendanceChart');
            if (attendanceCtx) {
                try {
                    new Chart(attendanceCtx, {
                        type: 'line',
                        data: {
                            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                            datasets: [{
                                label: 'Present',
                                data: [142, 145, 148, 150, 147, 144, 149],
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#4f46e5',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                borderWidth: 4
                            }, {
                                label: 'Late Arrivals',
                                data: [8, 12, 6, 9, 15, 18, 11],
                                borderColor: '#ef4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#ef4444',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                borderWidth: 4
                            }, {
                                label: 'Absent',
                                data: [6, 4, 2, 3, 4, 5, 2],
                                borderColor: '#f59e0b',
                                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#f59e0b',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                borderWidth: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 25,
                                        usePointStyle: true,
                                        color: '#374151',
                                        font: {
                                            size: 12,
                                            weight: '500'
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(31, 41, 55, 0.95)',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    borderColor: '#6b7280',
                                    borderWidth: 1,
                                    cornerRadius: 8,
                                    titleFont: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    bodyFont: {
                                        size: 13
                                    },
                                    padding: 12
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11,
                                            weight: '500'
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11
                                        }
                                    }
                                }
                            }
                        }
                    });
                    console.log('✅ Enhanced attendance chart created');
                } catch (error) {
                    console.error('❌ Attendance chart error:', error);
                }
            }

            // Leave Chart
            const leaveCtx = document.getElementById('leaveChart');
            if (leaveCtx) {
                try {
                    new Chart(leaveCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Annual Leave', 'Sick Leave', 'Emergency', 'Maternity'],
                            datasets: [{
                                data: [45, 25, 20, 10],
                                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '70%',
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    callbacks: {
                                        label: function(context) {
                                            return context.label + ': ' + context.parsed + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                    console.log('✅ Leave chart created');
                } catch (error) {
                    console.error('❌ Leave chart error:', error);
                }
            }

            // Attendance Trend Chart (Mini chart)
            const attendanceTrendCtx = document.getElementById('attendanceTrendChart');
            if (attendanceTrendCtx) {
                try {
                    new Chart(attendanceTrendCtx, {
                        type: 'line',
                        data: {
                            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                            datasets: [{
                                data: [94, 96, 98, 96],
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 4,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    display: false
                                },
                                y: {
                                    display: false,
                                    min: 90,
                                    max: 100
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    enabled: true,
                                    backgroundColor: '#1f2937',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    callbacks: {
                                        label: function(context) {
                                            return 'Attendance: ' + context.parsed.y + '%';
                                        }
                                    }
                                }
                            },
                            elements: {
                                point: {
                                    hoverRadius: 6
                                }
                            }
                        }
                    });
                    console.log('✅ Enhanced attendance trend chart created');
                } catch (error) {
                    console.error('❌ Attendance trend chart error:', error);
                }
            }

            // Department Chart with enhanced data
            const departmentCtx = document.getElementById('departmentChart');
            if (departmentCtx) {
                try {
                    new Chart(departmentCtx, {
                        type: 'bar',
                        data: {
                            labels: ['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations', 'Legal', 'R&D'],
                            datasets: [{
                                label: 'Employees',
                                data: [45, 12, 18, 15, 22, 28, 8, 16],
                                backgroundColor: [
                                    '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6',
                                    '#ef4444', '#06b6d4', '#f97316', '#84cc16'
                                ],
                                borderRadius: 12,
                                borderSkipped: false,
                                barThickness: 35,
                                hoverBackgroundColor: [
                                    '#2563eb', '#059669', '#d97706', '#7c3aed',
                                    '#dc2626', '#0891b2', '#ea580c', '#65a30d'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    cornerRadius: 8,
                                    titleFont: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    bodyFont: {
                                        size: 13
                                    },
                                    padding: 12,
                                    callbacks: {
                                        label: function(context) {
                                            return context.label + ': ' + context.parsed.y + ' employees';
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11,
                                            weight: '500'
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11
                                        }
                                    }
                                }
                            }
                        }
                    });
                    console.log('✅ Enhanced department chart created');
                } catch (error) {
                    console.error('❌ Department chart error:', error);
                }
            }

            // Growth Chart with dual-axis
            const growthCtx = document.getElementById('growthChart');
            if (growthCtx) {
                try {
                    new Chart(growthCtx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                            datasets: [{
                                label: 'Total Employees',
                                data: [125, 128, 132, 138, 142, 145, 148, 151, 154, 156],
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 4,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#3b82f6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                yAxisID: 'y'
                            }, {
                                label: 'Monthly Revenue (K)',
                                data: [720, 750, 780, 810, 825, 840, 860, 875, 890, 905],
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 4,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                yAxisID: 'y1'
                            }, {
                                label: 'Productivity Score',
                                data: [85, 87, 86, 88, 90, 89, 91, 92, 91, 93],
                                borderColor: '#8b5cf6',
                                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                                borderWidth: 4,
                                fill: false,
                                tension: 0.4,
                                pointBackgroundColor: '#8b5cf6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                yAxisID: 'y2'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        color: '#6b7280',
                                        usePointStyle: true,
                                        padding: 20,
                                        font: {
                                            size: 12,
                                            weight: '500'
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    cornerRadius: 8,
                                    titleFont: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    bodyFont: {
                                        size: 13
                                    },
                                    padding: 12
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11,
                                            weight: '500'
                                        }
                                    }
                                },
                                y: {
                                    type: 'linear',
                                    display: true,
                                    position: 'left',
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6'
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11
                                        }
                                    },
                                    title: {
                                        display: true,
                                        text: 'Employees',
                                        color: '#6b7280'
                                    }
                                },
                                y1: {
                                    type: 'linear',
                                    display: true,
                                    position: 'right',
                                    grid: {
                                        drawOnChartArea: false
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 11
                                        }
                                    },
                                    title: {
                                        display: true,
                                        text: 'Revenue ($K)',
                                        color: '#6b7280'
                                    }
                                },
                                y2: {
                                    type: 'linear',
                                    display: false,
                                    min: 0,
                                    max: 100
                                }
                            }
                        }
                    });
                    console.log('✅ Enhanced growth chart created');
                } catch (error) {
                    console.error('❌ Growth chart error:', error);
                }
            }

            console.log('🎉 All charts initialized successfully!');
        }
    </script>
@endsection
