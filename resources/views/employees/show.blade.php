@extends('app')

@section('page-title', 'Employee Details')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center space-x-4">
                <a href="{{ route('employees.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Employees
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900">Employee Profile</h1>
                    <p class="text-gray-600 mt-1">View detailed employee information</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('employees.edit', $employee) }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Employee
                    </a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this employee?')"
                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Employee Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex flex-col items-center">
                        <div
                            class="w-32 h-32 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center mb-4">
                            <span
                                class="text-4xl font-bold text-white">{{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $employee->first_name }} {{ $employee->last_name }}
                        </h2>
                        <p class="text-gray-600">{{ $employee->designation->title ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $employee->department->name ?? 'N/A' }}</p>

                        <div class="mt-4 w-full">
                            <span
                                class="px-3 py-1 text-sm rounded-full {{ $employee->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </div>

                        <div class="mt-6 w-full border-t pt-6">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">Employee ID</span>
                                    <span class="text-sm font-medium">{{ $employee->employee_id ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">Join Date</span>
                                    <span
                                        class="text-sm font-medium">{{ $employee->hire_date ? $employee->hire_date->format('M d, Y') : 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-500">Experience</span>
                                    <span class="text-sm font-medium">
                                        @if ($employee->hire_date)
                                            {{ $employee->hire_date->diffInYears(now()) }} years
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employee Details -->
            <div class="lg:col-span-2">
                <div class="space-y-6">
                    <!-- Personal Information -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">First Name</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->first_name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Last Name</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->last_name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Phone</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->phone ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Date of Birth</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $employee->date_of_birth ? $employee->date_of_birth->format('M d, Y') : 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Gender</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->gender ?? 'N/A' }}</p>
                            </div>
                        </div>

                        @if ($employee->address)
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-500">Address</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->address }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Employment Information -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Employment Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Department</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->department->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Designation</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->designation->title ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Hire Date</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $employee->hire_date ? $employee->hire_date->format('M d, Y') : 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Employment Type</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $employee->employment_type ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Salary Information -->
                    @if ($employee->salaries->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Salary Information</h3>
                            @php $latestSalary = $employee->salaries->first(); @endphp
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Basic Salary</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        ${{ number_format($latestSalary->basic_salary ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Allowances</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        ${{ number_format($latestSalary->allowances ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Total Salary</label>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">
                                        ${{ number_format(($latestSalary->basic_salary ?? 0) + ($latestSalary->allowances ?? 0), 2) }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Effective Date</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ $latestSalary->effective_date ? $latestSalary->effective_date->format('M d, Y') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <button
                                class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-calendar-check text-indigo-600 text-xl mb-2"></i>
                                <span class="text-sm text-gray-700">View Attendance</span>
                            </button>
                            <button
                                class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-calendar-times text-green-600 text-xl mb-2"></i>
                                <span class="text-sm text-gray-700">Leave History</span>
                            </button>
                            <button
                                class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-dollar-sign text-yellow-600 text-xl mb-2"></i>
                                <span class="text-sm text-gray-700">Payroll</span>
                            </button>
                            <button
                                class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fas fa-chart-line text-purple-600 text-xl mb-2"></i>
                                <span class="text-sm text-gray-700">Performance</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
