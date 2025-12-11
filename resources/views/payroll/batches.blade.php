<!-- Payroll Batches -->
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900">Payroll Batches</h3>
        <a href="{{ route('payroll.batches.create') }}"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
            Create New Batch
        </a>
    </div>

    <!-- Batch List -->
    <div class="space-y-4">
        @if ($recentBatches && $recentBatches->count() > 0)
            @foreach ($recentBatches as $batch)
                <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <h4 class="text-lg font-medium text-gray-900">{{ $batch->name }}</h4>
                                <span
                                    class="px-2 py-1 text-xs rounded-full 
                                {{ $batch->status === 'approved'
                                    ? 'bg-green-100 text-green-800'
                                    : ($batch->status === 'processed'
                                        ? 'bg-blue-100 text-blue-800'
                                        : ($batch->status === 'pending'
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($batch->status) }}
                                </span>
                            </div>
                            <div class="mt-1 text-sm text-gray-500">
                                Period: {{ $batch->period_start->format('M d, Y') }} -
                                {{ $batch->period_end->format('M d, Y') }}
                            </div>
                            <div class="mt-1 text-sm text-gray-500">
                                Created: {{ $batch->created_at->format('M d, Y') }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-semibold text-gray-900">
                                ${{ number_format($batch->total_amount, 2) }}
                            </div>
                            <div class="mt-2 space-x-2">
                                @if ($batch->status === 'draft')
                                    <button
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">Process</button>
                                    <button
                                        class="text-green-600 hover:text-green-800 text-sm font-medium">Edit</button>
                                @elseif($batch->status === 'processed')
                                    <button
                                        class="text-green-600 hover:text-green-800 text-sm font-medium">Approve</button>
                                    <button class="text-red-600 hover:text-red-800 text-sm font-medium">Reject</button>
                                @endif
                                <button class="text-gray-600 hover:text-gray-800 text-sm font-medium">View</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No payroll batches</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by creating your first payroll batch.</p>
                <div class="mt-6">
                    <a href="{{ route('payroll.batches.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Create Payroll Batch
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
