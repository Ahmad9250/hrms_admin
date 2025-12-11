@extends('app')

@section('page-title', 'Departments')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Department Management</h1>
                <p class="text-gray-600 mt-1">Organize and manage company departments</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <button
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <button id="addDepartmentBtn"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Department
                </button>
            </div>
        </div>
    </div>

    <!-- Department Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">Total Departments</p>
                    <p class="text-3xl font-bold">8</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-building text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Total Employees</p>
                    <p class="text-3xl font-bold">156</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-400 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100">Department Heads</p>
                    <p class="text-3xl font-bold">8</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-orange-400 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100">Avg. Team Size</p>
                    <p class="text-3xl font-bold">19.5</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- IT Department -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-laptop-code text-xl text-white"></i>
                </div>
                <div class="flex space-x-2">
                    <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 mb-2">Information Technology</h3>
            <p class="text-sm text-gray-600 mb-4">Responsible for all technology systems and digital infrastructure</p>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-xs text-gray-500">Employees</p>
                    <p class="text-lg font-semibold text-gray-900">45</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Budget</p>
                    <p class="text-lg font-semibold text-gray-900">$2.5M</p>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-2">Department Head</p>
                <div class="flex items-center">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-2">
                        <span class="text-xs font-bold text-white">JD</span>
                    </div>
                    <span class="text-sm text-gray-900">John Doe</span>
                </div>
            </div>

            <button
                class="w-full px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                View Details
            </button>
        </div>

        <!-- HR Department -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-xl text-white"></i>
                </div>
                <div class="flex space-x-2">
                    <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 mb-2">Human Resources</h3>
            <p class="text-sm text-gray-600 mb-4">Managing employee relations, policies, and organizational development</p>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-xs text-gray-500">Employees</p>
                    <p class="text-lg font-semibold text-gray-900">12</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Budget</p>
                    <p class="text-lg font-semibold text-gray-900">$850K</p>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-2">Department Head</p>
                <div class="flex items-center">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center mr-2">
                        <span class="text-xs font-bold text-white">SJ</span>
                    </div>
                    <span class="text-sm text-gray-900">Sarah Johnson</span>
                </div>
            </div>

            <button
                class="w-full px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                View Details
            </button>
        </div>

        <!-- Finance Department -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-xl text-white"></i>
                </div>
                <div class="flex space-x-2">
                    <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 mb-2">Finance</h3>
            <p class="text-sm text-gray-600 mb-4">Financial planning, accounting, and budget management</p>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-xs text-gray-500">Employees</p>
                    <p class="text-lg font-semibold text-gray-900">18</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Budget</p>
                    <p class="text-lg font-semibold text-gray-900">$1.2M</p>
                </div>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-2">Department Head</p>
                <div class="flex items-center">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-2">
                        <span class="text-xs font-bold text-white">MW</span>
                    </div>
                    <span class="text-sm text-gray-900">Mike Wilson</span>
                </div>
            </div>

            <button
                class="w-full px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                View Details
            </button>
        </div>

        <!-- Add New Department Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border-2 border-dashed border-gray-200">
            <div class="flex flex-col items-center justify-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-plus text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Add New Department</h3>
                <p class="text-sm text-gray-500 text-center mb-4">Create a new department for your organization</p>
                <button id="addDepartmentBtn2"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Department
                </button>
            </div>
        </div>
    </div>

    <!-- Department Structure Chart -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Department Structure Overview</h2>
        <div class="relative">
            <canvas id="departmentChart" width="400" height="300"></canvas>
        </div>
    </div>

    <script>
        // Department Chart
        const ctx = document.getElementById('departmentChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['IT', 'HR', 'Finance', 'Marketing', 'Operations', 'Sales'],
                datasets: [{
                    data: [45, 12, 18, 22, 35, 24],
                    backgroundColor: [
                        '#3B82F6',
                        '#EC4899',
                        '#10B981',
                        '#8B5CF6',
                        '#F59E0B',
                        '#EF4444'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    </script>
@endsection
