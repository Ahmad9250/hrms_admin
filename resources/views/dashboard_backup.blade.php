@extends('app')

@section('page-title', 'Dashboard')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Employees -->
        <div class="stat-card-blue rounded-xl p-6 text-white card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white text-opacity-80 text-sm font-medium">Total Employees</p>
                    <p class="text-3xl font-bold">{{ $totalEmployees ?? 45 }}</p>
                    <p class="text-white text-opacity-60 text-xs mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+12% from last month
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Departments -->
        <div class="stat-card-green rounded-xl p-6 text-white card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white text-opacity-80 text-sm font-medium">Departments</p>
                    <p class="text-3xl font-bold">{{ $totalDepartments ?? 8 }}</p>
                    <p class="text-white text-opacity-60 text-xs mt-1">
                        <i class="fas fa-minus mr-1"></i>No change
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-building text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Monthly Payroll -->
        <div class="stat-card-purple rounded-xl p-6 text-white card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white text-opacity-80 text-sm font-medium">Monthly Payroll</p>
                    <p class="text-3xl font-bold">${{ number_format($monthlyPayroll ?? 485000, 0) }}</p>
                    <p class="text-white text-opacity-60 text-xs mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+8% from last month
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Present Today -->
        <div class="stat-card rounded-xl p-6 text-white card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white text-opacity-80 text-sm font-medium">Present Today</p>
                    <p class="text-3xl font-bold">{{ $presentToday ?? 42 }}</p>
                    <p class="text-white text-opacity-60 text-xs mt-1">
                        <i class="fas fa-check mr-1"></i>93% attendance rate
                    </p>
                </div>
                <div class="p-3 bg-white bg-opacity-20 rounded-full">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Attendance Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Attendance Overview</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded-full">7 Days</button>
                    <button class="px-3 py-1 text-xs text-gray-500 rounded-full">30 Days</button>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Leave Distribution -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Leave Distribution</h3>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="leaveChart"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                        <span class="text-sm text-gray-600">Annual Leave</span>
                    </div>
                    <span class="text-sm font-medium">45%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span class="text-sm text-gray-600">Sick Leave</span>
                    </div>
                    <span class="text-sm font-medium">25%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                        <span class="text-sm text-gray-600">Emergency</span>
                    </div>
                    <span class="text-sm font-medium">20%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                        <span class="text-sm text-gray-600">Maternity</span>
                    </div>
                    <span class="text-sm font-medium">10%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Stats & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Department Employee Distribution -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Employees by Department</h3>
                <button class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View All</button>
            </div>
            <div class="relative h-80">
                <canvas id="departmentChart"></canvas>
            </div>
        </div> <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">New employee joined</p>
                        <p class="text-xs text-gray-500">Alex Brown joined IT Department</p>
                        <p class="text-xs text-gray-400 mt-1">2 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">Leave approved</p>
                        <p class="text-xs text-gray-500">Sarah's vacation leave approved</p>
                        <p class="text-xs text-gray-400 mt-1">4 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-purple-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">Payroll processed</p>
                        <p class="text-xs text-gray-500">October payroll completed</p>
                        <p class="text-xs text-gray-400 mt-1">1 day ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation text-yellow-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">Attendance alert</p>
                        <p class="text-xs text-gray-500">3 employees marked late</p>
                        <p class="text-xs text-gray-400 mt-1">2 days ago</p>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <button class="w-full text-center text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    View All Activities
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Employee Performance -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Employee Performance</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-star text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Excellent</p>
                            <p class="text-xs text-gray-500">15 employees</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-20 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 33%"></div>
                        </div>
                        <span class="text-xs text-gray-500">33%</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-thumbs-up text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Good</p>
                            <p class="text-xs text-gray-500">22 employees</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-20 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 49%"></div>
                        </div>
                        <span class="text-xs text-gray-500">49%</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-yellow-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Average</p>
                            <p class="text-xs text-gray-500">8 employees</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-20 bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 18%"></div>
                        </div>
                        <span class="text-xs text-gray-500">18%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Trends -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Attendance Trends</h3>
            <div class="relative h-32 mb-4">
                <canvas id="attendanceTrendChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="text-2xl font-bold text-green-600">96%</p>
                    <p class="text-xs text-gray-500">This Week</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-blue-600">94%</p>
                    <p class="text-xs text-gray-500">This Month</p>
                </div>
            </div>
        </div>

        <!-- Leave Analytics -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Leave Analytics</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Pending Requests</span>
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">5</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Approved This Month</span>
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">23</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Average Days/Employee</span>
                    <span class="text-sm font-semibold text-gray-900">2.3</span>
                </div>
                <div class="pt-2 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">Most Common</span>
                        <span class="text-xs font-medium text-gray-700">Annual Leave</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Performance Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Department Performance</h3>
            <div class="relative h-64">
                <canvas id="departmentChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Monthly Growth</h3>
            <div class="relative h-64">
                <canvas id="growthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 bg-white rounded-xl shadow-sm p-6 card-hover">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Quick Actions</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button
                class="flex flex-col items-center p-4 border-2 border-dashed border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <i class="fas fa-user-plus text-indigo-600 text-2xl mb-2"></i>
                <span class="text-sm font-medium text-gray-700">Add Employee</span>
            </button>

            <button
                class="flex flex-col items-center p-4 border-2 border-dashed border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <i class="fas fa-calendar-plus text-green-600 text-2xl mb-2"></i>
                <span class="text-sm font-medium text-gray-700">Process Payroll</span>
            </button>

            <button
                class="flex flex-col items-center p-4 border-2 border-dashed border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors">
                <i class="fas fa-chart-line text-purple-600 text-2xl mb-2"></i>
                <span class="text-sm font-medium text-gray-700">View Reports</span>
            </button>

            <button
                class="flex flex-col items-center p-4 border-2 border-dashed border-gray-200 rounded-lg hover:border-yellow-300 hover:bg-yellow-50 transition-colors">
                <i class="fas fa-cog text-yellow-600 text-2xl mb-2"></i>
                <span class="text-sm font-medium text-gray-700">Settings</span>
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Debug: Check if Chart.js is loaded
            console.log('Chart.js loaded:', typeof Chart !== 'undefined');

            if (typeof Chart === 'undefined') {
                console.error('Chart.js is not loaded');
                return;
            }

            // Set default chart options
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#6b7280';

            // Attendance Line Chart
            const attendanceCtx = document.getElementById('attendanceChart');
            if (attendanceCtx) {
                console.log('Creating attendance chart');
                try {
                    new Chart(attendanceCtx, {
                        type: 'line',
                        data: {
                            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                            datasets: [{
                                label: 'Present',
                                data: [142, 145, 138, 150, 147, 144, 149],
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#4f46e5',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                borderWidth: 3
                            }, {
                                label: 'Late Arrivals',
                                data: [8, 12, 5, 6, 9, 11, 7],
                                borderColor: '#ef4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#ef4444',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                borderWidth: 3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 12
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#f3f4f6',
                                        borderDash: [2, 4]
                                    },
                                    ticks: {
                                        color: '#6b7280',
                                        font: {
                                            size: 12
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 20,
                                        usePointStyle: true,
                                        color: '#374151',
                                        font: {
                                            size: 12
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(31, 41, 55, 0.95)',
                                    titleColor: '#ffffff',
                                    bodyColor: '#ffffff',
                                    borderColor: '#374151',
                                    borderWidth: 1,
                                    cornerRadius: 8
                                }
                            }
                        }
                    });
                    console.log('Attendance chart created successfully');
                } catch (error) {
                    console.error('Error creating attendance chart:', error);
                }
            } else {
                console.error('Attendance chart canvas not found');
            }

            // Leave Donut Chart
            const leaveCtx = document.getElementById('leaveChart');
            if (leaveCtx) {
                console.log('Creating leave chart');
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
                                    borderColor: '#374151',
                                    borderWidth: 1,
                                    callbacks: {
                                        label: function(context) {
                                            return context.label + ': ' + context.parsed + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                    console.log('Leave chart created successfully');
                } catch (error) {
                    console.error('Error creating leave chart:', error);
                }
            } else {
                console.error('Leave chart canvas not found');
            }
        }
        }
        }
        }
        }
        });
        }

        // Department Bar Chart
        const departmentCtx = document.getElementById('departmentChart');
        if (departmentCtx) {
            new Chart(departmentCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations'],
                    datasets: [{
                        label: 'Employees',
                        data: [45, 12, 18, 22, 24, 35],
                        backgroundColor: [
                            '#3b82f6', '#10b981', '#f59e0b',
                            '#8b5cf6', '#ef4444', '#06b6d4'
                        ],
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6'
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#374151',
                            borderWidth: 1
                        }
                    }
                }
            });
        }

        // Attendance Trend Chart (Small Line Chart)
        const attendanceTrendCtx = document.getElementById('attendanceTrendChart');
        if (attendanceTrendCtx) {
            new Chart(attendanceTrendCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        data: [94, 96, 98, 92, 95, 88, 90],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 4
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
                            display: false
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    },
                    elements: {
                        line: {
                            tension: 0.4
                        }
                    }
                }
            });
        }

        // Department Performance Chart
        const departmentCtx = document.getElementById('departmentChart');
        if (departmentCtx) {
            new Chart(departmentCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['IT', 'HR', 'Finance', 'Marketing', 'Sales', 'Operations'],
                    datasets: [{
                        label: 'Performance Score',
                        data: [85, 92, 78, 88, 90, 82],
                        backgroundColor: [
                            '#3b82f6', '#10b981', '#f59e0b',
                            '#ef4444', '#8b5cf6', '#06b6d4'
                        ],
                        borderRadius: 8,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: '#f3f4f6',
                                borderDash: [2, 4]
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff'
                        }
                    }
                }
            });
        }

        // Growth Chart
        const growthCtx = document.getElementById('growthChart');
        if (growthCtx) {
            new Chart(growthCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                                label: 'Employees',
                                data: [35, 38, 40, 42, 44, 45],
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Revenue ($K)',
                                data: [420, 450, 465, 470, 480, 485],
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#6b7280',
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                beginAtZero: true,
                                grid: {
                                    color: '#f3f4f6',
                                    borderDash: [2, 4]
                                },
                                ticks: {
                                    color: '#6b7280',
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                beginAtZero: true,
                                grid: {
                                    drawOnChartArea: false
                                },
                                ticks: {
                                    color: '#6b7280',
                                    font: {
                                        size: 12
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: '#6b7280',
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1f2937',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff'
                            }
                        }
                    }); console.log('Growth chart created successfully');
            }
            catch (error) {
                console.error('Error creating growth chart:', error);
            }
        } else {
            console.error('Growth chart canvas not found');
        }

        console.log('All chart initialization completed');
        });
    </script>
@endsection
