@extends('app')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Payroll Management</h1>
                    <p class="text-gray-600">Manage employee salaries and payroll batches</p>
                </div>
                <div class="space-x-3">
                    <a href="{{ route('payroll.batches.create') }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                        Create Payroll Batch
                    </a>
                    <a href="{{ route('payroll.salaries.create') }}"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                        Add Salary Record
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="bg-white shadow rounded-lg">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="{{ route('payroll.index', ['tab' => 'overview']) }}"
                        class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ !request('tab') || request('tab') == 'overview' ? 'border-blue-500 text-blue-600' : '' }}">
                        Overview
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'batches']) }}"
                        class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'batches' ? 'border-blue-500 text-blue-600' : '' }}">
                        Payroll Batches
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'salaries']) }}"
                        class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'salaries' ? 'border-blue-500 text-blue-600' : '' }}">
                        Employee Salaries
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'payslips']) }}"
                        class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'payslips' ? 'border-blue-500 text-blue-600' : '' }}">
                        Payslips
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'reports']) }}"
                        class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'reports' ? 'border-blue-500 text-blue-600' : '' }}">
                        Reports
                    </a>
                </nav>
            </div>

            <div class="p-6">
                @if (!request('tab') || request('tab') == 'overview')
                    @include('payroll.overview')
                @elseif(request('tab') == 'batches')
                    @include('payroll.batches')
                @elseif(request('tab') == 'salaries')
                    @include('payroll.salaries')
                @elseif(request('tab') == 'payslips')
                    @include('payroll.payslips')
                @elseif(request('tab') == 'reports')
                    @include('payroll.reports')
                @endif
            </div>
        </div>
    </div>
@endsection
