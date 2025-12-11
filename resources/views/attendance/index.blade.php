@extends('app')

@section('page-title', 'Attendance')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Attendance Management</h1>
                <p class="text-gray-600 mt-1">Track and manage employee attendance</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <button
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Report
                </button>
                <button id="checkInBtn"
                    class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-clock mr-2"></i>Check In
                </button>
                <button id="checkOutBtn"
                    class="hidden inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-clock mr-2"></i>Check Out
                </button>
            </div>
        </div>
    </div>

    <!-- My Attendance Today -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">My Attendance Today</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-900" id="currentTime">--:--</div>
                <div class="text-sm text-gray-500">Current Time</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600" id="checkInTime">--:--</div>
                <div class="text-sm text-gray-500">Check In</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-red-600" id="checkOutTime">--:--</div>
                <div class="text-sm text-gray-500">Check Out</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600" id="workingHours">0h 0m</div>
                <div class="text-sm text-gray-500">Working Hours</div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Present Today</p>
                    <p class="text-3xl font-bold">142</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-400 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100">Absent Today</p>
                    <p class="text-3xl font-bold">8</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-times text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100">Late Arrivals</p>
                    <p class="text-3xl font-bold">12</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">On Leave</p>
                    <p class="text-3xl font-bold">5</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-times text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                <input type="date" value="{{ date('Y-m-01') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                <input type="date" value="{{ date('Y-m-d') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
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
                    <option>Present</option>
                    <option>Absent</option>
                    <option>Late</option>
                    <option>Half Day</option>
                </select>
            </div>

            <div class="flex items-end">
                <button class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Attendance Calendar -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Attendance Calendar</h2>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">
                    <i class="fas fa-chevron-left mr-1"></i>Previous
                </button>
                <span class="px-4 py-1 text-sm bg-indigo-100 text-indigo-700 rounded font-medium">
                    {{ date('F Y') }}
                </span>
                <button class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded">
                    Next<i class="fas fa-chevron-right ml-1"></i>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center mb-4">
            <div class="font-medium text-gray-600 py-2">Sun</div>
            <div class="font-medium text-gray-600 py-2">Mon</div>
            <div class="font-medium text-gray-600 py-2">Tue</div>
            <div class="font-medium text-gray-600 py-2">Wed</div>
            <div class="font-medium text-gray-600 py-2">Thu</div>
            <div class="font-medium text-gray-600 py-2">Fri</div>
            <div class="font-medium text-gray-600 py-2">Sat</div>
        </div>

        <div class="grid grid-cols-7 gap-2">
            <!-- Sample calendar days -->
            @for ($i = 1; $i <= 31; $i++)
                <div class="aspect-square border border-gray-200 rounded-lg p-2 hover:bg-gray-50 cursor-pointer">
                    <div class="text-sm font-medium text-gray-900">{{ $i }}</div>
                    @if ($i % 7 == 0)
                        <div class="text-xs text-red-600 mt-1">Absent</div>
                    @elseif($i % 5 == 0)
                        <div class="text-xs text-yellow-600 mt-1">Late</div>
                    @else
                        <div class="text-xs text-green-600 mt-1">Present</div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    <!-- Today's Attendance -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Today's Attendance</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check In
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check
                            Out
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Working
                            Hours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-white">JD</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">John Doe</div>
                                    <div class="text-sm text-gray-500">Senior Developer</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">09:00 AM</div>
                            <div class="text-sm text-gray-500">On Time</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">06:30 PM</div>
                            <div class="text-sm text-gray-500">Regular</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">9h 30m</div>
                            <div class="text-sm text-gray-500">Normal</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Present</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-white">SJ</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Sarah Johnson</div>
                                    <div class="text-sm text-gray-500">HR Manager</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">09:15 AM</div>
                            <div class="text-sm text-red-500">15 min late</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">06:00 PM</div>
                            <div class="text-sm text-gray-500">Regular</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">8h 45m</div>
                            <div class="text-sm text-gray-500">Short</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Late</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-white">MW</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Mike Wilson</div>
                                    <div class="text-sm text-gray-500">Developer</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-400">--</div>
                            <div class="text-sm text-red-500">Not checked in</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-400">--</div>
                            <div class="text-sm text-gray-500">--</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-400">--</div>
                            <div class="text-sm text-gray-500">--</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Absent</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Check In/Out Modal -->
    <div id="attendanceModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Check In</h3>
                    <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="attendanceForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Time</label>
                        <div class="text-lg font-semibold text-gray-900" id="modalCurrentTime">--:--</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <div class="text-sm text-gray-600" id="locationInfo">Getting location...</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Note (Optional)</label>
                        <textarea id="attendanceNote" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Add a note..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelBtn"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button type="submit" id="confirmBtn"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                            <i class="fas fa-clock mr-2"></i>Confirm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentLocation = {
                latitude: null,
                longitude: null
            };
            let isCheckedIn = false;

            // Initialize
            updateCurrentTime();
            checkUserAttendanceStatus();

            // Current time update
            function updateCurrentTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', {
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit'
                });
                document.getElementById('currentTime').textContent = timeString;

                // Update modal time if visible
                const modalTime = document.getElementById('modalCurrentTime');
                if (modalTime) {
                    modalTime.textContent = timeString;
                }
            }
            setInterval(updateCurrentTime, 1000);

            // Check-in button
            document.getElementById('checkInBtn').addEventListener('click', function() {
                openAttendanceModal('checkin');
            });

            // Check-out button  
            document.getElementById('checkOutBtn').addEventListener('click', function() {
                openAttendanceModal('checkout');
            });

            // Modal functions
            function openAttendanceModal(type) {
                const modal = document.getElementById('attendanceModal');
                const title = document.getElementById('modalTitle');
                const confirmBtn = document.getElementById('confirmBtn');

                title.textContent = type === 'checkin' ? 'Check In' : 'Check Out';
                confirmBtn.innerHTML =
                    `<i class="fas fa-clock mr-2"></i>${type === 'checkin' ? 'Check In' : 'Check Out'}`;

                modal.classList.remove('hidden');
                updateCurrentTime(); // Update modal time
                getCurrentLocation();
            }

            // Close modal
            [document.getElementById('closeModal'), document.getElementById('cancelBtn')].forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('attendanceModal').classList.add('hidden');
                });
            });

            // Close modal when clicking outside
            document.getElementById('attendanceModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });

            // Get current location
            function getCurrentLocation() {
                const locationInfo = document.getElementById('locationInfo');

                if (navigator.geolocation) {
                    locationInfo.textContent = 'Getting your location...';
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            currentLocation.latitude = position.coords.latitude;
                            currentLocation.longitude = position.coords.longitude;
                            locationInfo.textContent =
                                `Location acquired (±${Math.round(position.coords.accuracy)}m accuracy)`;
                        },
                        function(error) {
                            locationInfo.textContent = 'Location not available';
                            console.error('Location error:', error);
                        }
                    );
                } else {
                    locationInfo.textContent = 'Geolocation not supported';
                }
            }

            // Handle attendance form submission
            document.getElementById('attendanceForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const note = document.getElementById('attendanceNote').value;
                const isCheckIn = document.getElementById('modalTitle').textContent === 'Check In';

                processAttendance(isCheckIn, note);
            });

            function processAttendance(isCheckIn, note) {
                const confirmBtn = document.getElementById('confirmBtn');
                const originalText = confirmBtn.innerHTML;

                confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                confirmBtn.disabled = true;

                // Simulate API call
                setTimeout(() => {
                    const now = new Date();
                    const timeString = now.toLocaleTimeString('en-US', {
                        hour12: false,
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    if (isCheckIn) {
                        document.getElementById('checkInTime').textContent = timeString;
                        document.getElementById('checkInBtn').classList.add('hidden');
                        document.getElementById('checkOutBtn').classList.remove('hidden');
                        localStorage.setItem(`checkIn_${new Date().toDateString()}`, timeString);
                        isCheckedIn = true;
                    } else {
                        document.getElementById('checkOutTime').textContent = timeString;
                        document.getElementById('checkOutBtn').classList.add('hidden');
                        document.getElementById('checkInBtn').classList.remove('hidden');
                        localStorage.setItem(`checkOut_${new Date().toDateString()}`, timeString);
                        updateWorkingHours();
                        isCheckedIn = false;
                    }

                    document.getElementById('attendanceModal').classList.add('hidden');
                    document.getElementById('attendanceNote').value = '';

                    confirmBtn.innerHTML = originalText;
                    confirmBtn.disabled = false;

                    // Show success message
                    showNotification(isCheckIn ? 'Checked in successfully!' : 'Checked out successfully!',
                        'success');

                }, 1500);
            }

            function updateWorkingHours() {
                const checkIn = document.getElementById('checkInTime').textContent;
                const checkOut = document.getElementById('checkOutTime').textContent;

                if (checkIn !== '--:--' && checkOut !== '--:--') {
                    const checkInTime = new Date(`2000-01-01 ${checkIn}`);
                    const checkOutTime = new Date(`2000-01-01 ${checkOut}`);
                    const diff = checkOutTime - checkInTime;
                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

                    document.getElementById('workingHours').textContent = `${hours}h ${minutes}m`;
                }
            }

            function checkUserAttendanceStatus() {
                const today = new Date().toDateString();
                const savedCheckIn = localStorage.getItem(`checkIn_${today}`);
                const savedCheckOut = localStorage.getItem(`checkOut_${today}`);

                if (savedCheckIn) {
                    document.getElementById('checkInTime').textContent = savedCheckIn;
                    document.getElementById('checkInBtn').classList.add('hidden');
                    document.getElementById('checkOutBtn').classList.remove('hidden');
                    isCheckedIn = true;

                    if (savedCheckOut) {
                        document.getElementById('checkOutTime').textContent = savedCheckOut;
                        document.getElementById('checkOutBtn').classList.add('hidden');
                        document.getElementById('checkInBtn').classList.remove('hidden');
                        isCheckedIn = false;
                        updateWorkingHours();
                    }
                }
            }

            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 'bg-blue-500'
            }`;
                notification.textContent = message;
                document.body.appendChild(notification);

                // Animate in
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);

                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }
        });
    </script>
@endsection
