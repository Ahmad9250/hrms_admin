@extends('app')

@section('page-title', 'Leave Management')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Leave Management</h1>
                <p class="text-gray-600 mt-1">Manage employee leave requests and balances</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <button
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Report
                </button>
                <button id="newLeaveBtn"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>New Leave Request
                </button>
            </div>
        </div>
    </div>

    <!-- Leave Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">Total Leaves</p>
                    <p class="text-3xl font-bold">156</p>
                    <p class="text-blue-100 text-sm">This month</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Approved</p>
                    <p class="text-3xl font-bold">124</p>
                    <p class="text-green-100 text-sm">79.5% approval rate</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100">Pending</p>
                    <p class="text-3xl font-bold">18</p>
                    <p class="text-yellow-100 text-sm">Awaiting approval</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-400 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100">Rejected</p>
                    <p class="text-3xl font-bold">14</p>
                    <p class="text-red-100 text-sm">8.9% rejection rate</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Balance Summary -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Leave Balance Summary</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-700">Annual Leave</h3>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">24 days total</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: 58%"></div>
                    </div>
                    <span class="text-sm text-gray-600">14/24 used</span>
                </div>
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-700">Sick Leave</h3>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">12 days total</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: 25%"></div>
                    </div>
                    <span class="text-sm text-gray-600">3/12 used</span>
                </div>
            </div>

            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-gray-700">Personal Leave</h3>
                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">6 days total</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: 33%"></div>
                    </div>
                    <span class="text-sm text-gray-600">2/6 used</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Employee</label>
                <input type="text" placeholder="Search employee..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Leave Type</label>
                <select
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option>All Types</option>
                    <option>Annual Leave</option>
                    <option>Sick Leave</option>
                    <option>Personal Leave</option>
                    <option>Maternity Leave</option>
                    <option>Emergency Leave</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option>All Status</option>
                    <option>Pending</option>
                    <option>Approved</option>
                    <option>Rejected</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                <select
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option>This Month</option>
                    <option>Last Month</option>
                    <option>This Quarter</option>
                    <option>This Year</option>
                    <option>Custom Range</option>
                </select>
            </div>

            <div class="flex items-end">
                <button class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Leave Requests -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Recent Leave Requests</h2>
                <div class="flex space-x-2">
                    <button class="text-sm text-gray-500 hover:text-gray-700 border border-gray-300 px-3 py-1 rounded">
                        <i class="fas fa-list mr-1"></i>List View
                    </button>
                    <button class="text-sm bg-indigo-100 text-indigo-700 px-3 py-1 rounded">
                        <i class="fas fa-th-large mr-1"></i>Card View
                    </button>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="space-y-4">
                <!-- Leave Request Card 1 -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-white">JD</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">John Doe</h3>
                                <p class="text-sm text-gray-600">Senior Developer • IT Department</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                            <p class="text-xs text-gray-500 mt-1">Applied 2 hours ago</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Leave Type</p>
                            <p class="font-medium text-gray-900">Annual Leave</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Duration</p>
                            <p class="font-medium text-gray-900">3 days</p>
                        </div>
                        <div>
                            <p class="text-gray-500">From - To</p>
                            <p class="font-medium text-gray-900">Dec 25 - Dec 27</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Reason</p>
                            <p class="font-medium text-gray-900">Family vacation</p>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <button class="text-indigo-600 hover:text-indigo-800 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </button>
                        <div class="flex space-x-2">
                            <button
                                class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm transition-colors">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                            <button
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm transition-colors">
                                <i class="fas fa-check mr-1"></i>Approve
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Leave Request Card 2 -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-white">SJ</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Sarah Johnson</h3>
                                <p class="text-sm text-gray-600">HR Manager • Human Resources</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-sm bg-green-100 text-green-800 rounded-full">Approved</span>
                            <p class="text-xs text-gray-500 mt-1">Approved yesterday</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Leave Type</p>
                            <p class="font-medium text-gray-900">Sick Leave</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Duration</p>
                            <p class="font-medium text-gray-900">1 day</p>
                        </div>
                        <div>
                            <p class="text-gray-500">From - To</p>
                            <p class="font-medium text-gray-900">Dec 20 - Dec 20</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Reason</p>
                            <p class="font-medium text-gray-900">Medical appointment</p>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <button class="text-indigo-600 hover:text-indigo-800 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </button>
                        <div class="text-sm text-gray-500">
                            Approved by Admin
                        </div>
                    </div>
                </div>

                <!-- Leave Request Card 3 -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-white">MW</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Mike Wilson</h3>
                                <p class="text-sm text-gray-600">Developer • IT Department</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-sm bg-red-100 text-red-800 rounded-full">Rejected</span>
                            <p class="text-xs text-gray-500 mt-1">Rejected 2 days ago</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Leave Type</p>
                            <p class="font-medium text-gray-900">Personal Leave</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Duration</p>
                            <p class="font-medium text-gray-900">5 days</p>
                        </div>
                        <div>
                            <p class="text-gray-500">From - To</p>
                            <p class="font-medium text-gray-900">Dec 22 - Dec 26</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Reason</p>
                            <p class="font-medium text-gray-900">Personal travel</p>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <button class="text-indigo-600 hover:text-indigo-800 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </button>
                        <div class="text-sm text-red-600">
                            Rejected: Insufficient leave balance
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
                <div class="text-sm text-gray-500">
                    Showing 1 to 3 of 24 leave requests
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
    </div>

    <!-- New Leave Request Modal -->
    <div id="leaveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-xl bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">New Leave Request</h3>
                    <button id="closeLeaveModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="leaveForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Leave Type *</label>
                            <select id="leaveType" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Select Leave Type</option>
                                <option value="annual">Annual Leave</option>
                                <option value="sick">Sick Leave</option>
                                <option value="personal">Personal Leave</option>
                                <option value="emergency">Emergency Leave</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Duration *</label>
                            <select id="leaveDuration" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Select Duration</option>
                                <option value="full_day">Full Day</option>
                                <option value="half_day">Half Day</option>
                                <option value="hourly">Hourly</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                            <input type="date" id="startDate" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
                            <input type="date" id="endDate" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                    </div>

                    <div id="halfDayOptions" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Half Day Period</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="halfDayPeriod" value="morning" class="mr-2">
                                <span class="text-sm text-gray-700">Morning (9:00 AM - 1:00 PM)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="halfDayPeriod" value="afternoon" class="mr-2">
                                <span class="text-sm text-gray-700">Afternoon (1:00 PM - 5:00 PM)</span>
                            </label>
                        </div>
                    </div>

                    <div id="hourlyOptions" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                            <input type="time" id="startTime"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                            <input type="time" id="endTime"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
                        <textarea id="leaveReason" required rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Please provide a reason for your leave request..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Attachment (Optional)</label>
                        <input type="file" id="leaveAttachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG (Max 5MB)
                        </p>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium text-blue-800">Leave Balance Information</span>
                        </div>
                        <div class="text-sm text-blue-700" id="balanceInfo">
                            Select a leave type to see your available balance.
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelLeaveBtn"
                            class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button type="submit" id="submitLeaveBtn"
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i>Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Leave balances by type
            const leaveBalances = {
                annual: {
                    available: 15,
                    total: 25
                },
                sick: {
                    available: 8,
                    total: 12
                },
                personal: {
                    available: 5,
                    total: 7
                },
                emergency: {
                    available: 3,
                    total: 3
                }
            };

            // New leave request modal
            document.getElementById('newLeaveBtn').addEventListener('click', function() {
                document.getElementById('leaveModal').classList.remove('hidden');
            });

            // Close modal
            [document.getElementById('closeLeaveModal'), document.getElementById('cancelLeaveBtn')].forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('leaveModal').classList.add('hidden');
                    resetLeaveForm();
                });
            });

            // Close modal when clicking outside
            document.getElementById('leaveModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                    resetLeaveForm();
                }
            });

            // Duration change handler
            document.getElementById('leaveDuration').addEventListener('change', function() {
                const halfDayOptions = document.getElementById('halfDayOptions');
                const hourlyOptions = document.getElementById('hourlyOptions');

                if (this.value === 'half_day') {
                    halfDayOptions.classList.remove('hidden');
                    hourlyOptions.classList.add('hidden');
                } else if (this.value === 'hourly') {
                    hourlyOptions.classList.remove('hidden');
                    halfDayOptions.classList.add('hidden');
                } else {
                    halfDayOptions.classList.add('hidden');
                    hourlyOptions.classList.add('hidden');
                }
            });

            // Leave type change handler
            document.getElementById('leaveType').addEventListener('change', function() {
                const balanceInfo = document.getElementById('balanceInfo');
                if (this.value && leaveBalances[this.value]) {
                    const balance = leaveBalances[this.value];
                    balanceInfo.textContent =
                        `You have ${balance.available} days available out of ${balance.total} total ${this.options[this.selectedIndex].text} days.`;
                } else {
                    balanceInfo.textContent = 'Select a leave type to see your available balance.';
                }
            });

            // Form submission
            document.getElementById('leaveForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = document.getElementById('submitLeaveBtn');
                const originalText = submitBtn.innerHTML;

                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
                submitBtn.disabled = true;

                // Simulate API call
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;

                    document.getElementById('leaveModal').classList.add('hidden');
                    resetLeaveForm();

                    showNotification('Leave request submitted successfully!', 'success');
                }, 2000);
            });

            function resetLeaveForm() {
                document.getElementById('leaveForm').reset();
                document.getElementById('halfDayOptions').classList.add('hidden');
                document.getElementById('hourlyOptions').classList.add('hidden');
                document.getElementById('balanceInfo').textContent =
                    'Select a leave type to see your available balance.';
            }

            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 'bg-blue-500'
            }`;
                notification.textContent = message;
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);

                setTimeout(() => {
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }
        });
    </script>
@endsection
