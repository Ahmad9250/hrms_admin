@extends('app')

@section('page-title', 'Employees')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Employee Management</h1>
                <p class="text-gray-600 mt-1">Manage your organization's employees</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <button
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <a href="{{ route('employees.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Employee
                </a>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <div class="relative">
                    <input type="text" placeholder="Search employees..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                <select
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option>All Departments</option>
                    <option>Human Resources</option>
                    <option>Information Technology</option>
                    <option>Finance</option>
                    <option>Marketing</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="flex items-end">
                <button class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Employee Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Sample Employee Cards -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-white">JD</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">John Doe</h3>
                    <p class="text-sm text-gray-600">Senior Developer</p>
                    <p class="text-xs text-gray-500">Information Technology</p>
                </div>
                <div class="flex flex-col items-end space-y-2">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Active</span>
                    <div class="flex space-x-1">
                        <button class="p-1 text-gray-400 hover:text-indigo-600">
                            <i class="fas fa-eye text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-blue-600">
                            <i class="fas fa-edit text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-red-600">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="text-xs text-gray-500">Employee ID</p>
                        <p class="text-sm font-medium text-gray-900">EMP001</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Join Date</p>
                        <p class="text-sm font-medium text-gray-900">Jan 15, 2020</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Salary</p>
                        <p class="text-sm font-medium text-gray-900">$75,000</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex space-x-2">
                <button
                    class="flex-1 px-3 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                    View Profile
                </button>
                <button
                    class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors">
                    Edit Details
                </button>
            </div>
        </div>

        <!-- Employee Card 2 -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-white">SJ</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Sarah Johnson</h3>
                    <p class="text-sm text-gray-600">HR Manager</p>
                    <p class="text-xs text-gray-500">Human Resources</p>
                </div>
                <div class="flex flex-col items-end space-y-2">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Active</span>
                    <div class="flex space-x-1">
                        <button class="p-1 text-gray-400 hover:text-indigo-600">
                            <i class="fas fa-eye text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-blue-600">
                            <i class="fas fa-edit text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-red-600">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="text-xs text-gray-500">Employee ID</p>
                        <p class="text-sm font-medium text-gray-900">EMP002</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Join Date</p>
                        <p class="text-sm font-medium text-gray-900">Mar 10, 2021</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Salary</p>
                        <p class="text-sm font-medium text-gray-900">$85,000</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex space-x-2">
                <button
                    class="flex-1 px-3 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                    View Profile
                </button>
                <button
                    class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors">
                    Edit Details
                </button>
            </div>
        </div>

        <!-- Employee Card 3 -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-white">MW</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">Mike Wilson</h3>
                    <p class="text-sm text-gray-600">Senior Developer</p>
                    <p class="text-xs text-gray-500">Information Technology</p>
                </div>
                <div class="flex flex-col items-end space-y-2">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Active</span>
                    <div class="flex space-x-1">
                        <button class="p-1 text-gray-400 hover:text-indigo-600">
                            <i class="fas fa-eye text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-blue-600">
                            <i class="fas fa-edit text-sm"></i>
                        </button>
                        <button class="p-1 text-gray-400 hover:text-red-600">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="text-xs text-gray-500">Employee ID</p>
                        <p class="text-sm font-medium text-gray-900">EMP003</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Join Date</p>
                        <p class="text-sm font-medium text-gray-900">Jun 01, 2022</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Salary</p>
                        <p class="text-sm font-medium text-gray-900">$70,000</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex space-x-2">
                <button
                    class="flex-1 px-3 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg text-sm transition-colors">
                    View Profile
                </button>
                <button
                    class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors">
                    Edit Details
                </button>
            </div>
        </div>

        <!-- Add New Employee Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border-2 border-dashed border-gray-200">
            <div class="flex flex-col items-center justify-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-plus text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Add New Employee</h3>
                <p class="text-sm text-gray-500 text-center mb-4">Click here to add a new employee to your organization</p>
                <a href="{{ route('employees.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Employee
                </a>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8 bg-white rounded-xl shadow-sm p-4">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Showing 1 to 3 of 45 employees
            </div>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">Previous</button>
                <button class="px-3 py-1 text-sm bg-indigo-600 text-white rounded">1</button>
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">2</button>
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">3</button>
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">Next</button>
            </div>
        </div>
    </div>
@endsection
