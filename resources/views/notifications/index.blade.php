@extends('app')

@section('page-title', 'Notifications')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notification Center</h1>
                <p class="text-gray-600 mt-1">Stay updated with latest activities and alerts</p>
            </div>
            <div class="mt-4 sm:mt-0 flex space-x-3">
                <button id="markAllReadBtn"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-check-double mr-2"></i>Mark All Read
                </button>
                <button id="notificationSettingsBtn"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-cog mr-2"></i>Settings
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-400 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">Unread</p>
                    <p class="text-3xl font-bold" id="unreadCount">12</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Today</p>
                    <p class="text-3xl font-bold" id="todayCount">8</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-orange-400 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100">Urgent</p>
                    <p class="text-3xl font-bold" id="urgentCount">3</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-400 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100">Total</p>
                    <p class="text-3xl font-bold" id="totalCount">47</p>
                </div>
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-wrap gap-4">
            <button
                class="notification-filter active px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm transition-colors"
                data-filter="all">
                All <span class="ml-1 bg-white bg-opacity-20 px-2 py-0.5 rounded-full text-xs">47</span>
            </button>
            <button
                class="notification-filter px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors"
                data-filter="unread">
                Unread <span class="ml-1 bg-gray-200 px-2 py-0.5 rounded-full text-xs">12</span>
            </button>
            <button
                class="notification-filter px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors"
                data-filter="leave">
                Leave Requests <span class="ml-1 bg-gray-200 px-2 py-0.5 rounded-full text-xs">5</span>
            </button>
            <button
                class="notification-filter px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors"
                data-filter="attendance">
                Attendance <span class="ml-1 bg-gray-200 px-2 py-0.5 rounded-full text-xs">8</span>
            </button>
            <button
                class="notification-filter px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors"
                data-filter="system">
                System <span class="ml-1 bg-gray-200 px-2 py-0.5 rounded-full text-xs">3</span>
            </button>
            <button
                class="notification-filter px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors"
                data-filter="urgent">
                Urgent <span class="ml-1 bg-red-500 text-white px-2 py-0.5 rounded-full text-xs">3</span>
            </button>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Notifications</h2>
        </div>

        <div class="divide-y divide-gray-200" id="notificationsList">
            <!-- Urgent Notification -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="urgent" data-read="false">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">Urgent: Multiple Failed Login Attempts</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Urgent</span>
                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            Multiple failed login attempts detected for user john.doe@company.com. Account has been
                            temporarily locked.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>2 minutes ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View
                                    Details</button>
                                <button class="text-xs text-gray-500 hover:text-gray-700">Mark as Read</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leave Request Notification -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="leave" data-read="false">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-times text-blue-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">New Leave Request</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">Leave</span>
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            Sarah Johnson has submitted a leave request for Dec 20-24, 2024 (5 days - Annual Leave).
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>15 minutes ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-green-600 hover:text-green-500 font-medium">Approve</button>
                                <button class="text-xs text-red-600 hover:text-red-500 font-medium">Reject</button>
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Notification -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="attendance"
                data-read="false">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">Late Arrival Alert</h3>
                            <div class="flex items-center space-x-2">
                                <span
                                    class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Attendance</span>
                                <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            Mike Wilson arrived 30 minutes late today (9:30 AM instead of 9:00 AM).
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>1 hour ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View
                                    Attendance</button>
                                <button class="text-xs text-gray-500 hover:text-gray-700">Mark as Read</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Notification -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="system" data-read="true">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-server text-green-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-medium text-gray-700">System Backup Completed</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">System</span>
                                <i class="fas fa-check-circle text-green-500 text-xs"></i>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mb-2">
                            Daily system backup completed successfully. All data has been backed up to cloud storage.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                <i class="fas fa-clock mr-1"></i>2 hours ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View
                                    Report</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employee Registration -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="employee" data-read="false">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-plus text-purple-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">New Employee Registration</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded-full">Employee</span>
                                <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            Alex Chen has been added to the system as a Frontend Developer in the IT department.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>3 hours ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View
                                    Profile</button>
                                <button class="text-xs text-gray-500 hover:text-gray-700">Mark as Read</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payroll Reminder -->
            <div class="notification-item p-6 hover:bg-gray-50 transition-colors" data-type="payroll" data-read="false">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-indigo-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">Payroll Processing Reminder</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-indigo-100 text-indigo-800 rounded-full">Payroll</span>
                                <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            Monthly payroll processing is due in 3 days (December 28, 2024). Please review and approve
                            timesheets.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>1 day ago
                            </span>
                            <div class="flex space-x-2">
                                <button class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">Start
                                    Processing</button>
                                <button class="text-xs text-gray-500 hover:text-gray-700">Mark as Read</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Load More -->
        <div class="p-6 border-t border-gray-200 text-center">
            <button id="loadMoreBtn"
                class="inline-flex items-center px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                <i class="fas fa-chevron-down mr-2"></i>Load More Notifications
            </button>
        </div>
    </div>

    <!-- Notification Settings Modal -->
    <div id="notificationSettingsModal"
        class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-xl bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Notification Settings</h3>
                    <button id="closeSettingsModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form class="space-y-6">
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Email Notifications</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Leave Requests</label>
                                    <p class="text-sm text-gray-500">Get notified when someone submits a leave request</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                    </div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Attendance Alerts</label>
                                    <p class="text-sm text-gray-500">Get notified about attendance issues</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                    </div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">System Updates</label>
                                    <p class="text-sm text-gray-500">Get notified about system maintenance and updates</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Push Notifications</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Urgent Alerts</label>
                                    <p class="text-sm text-gray-500">Immediately notify about urgent issues</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                    </div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">New Messages</label>
                                    <p class="text-sm text-gray-500">Get notified about new messages and comments</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Frequency</h4>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="radio" name="frequency" value="immediate" checked class="mr-3">
                                <span class="text-sm text-gray-700">Immediate - Send notifications as they occur</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="frequency" value="hourly" class="mr-3">
                                <span class="text-sm text-gray-700">Hourly - Bundle notifications every hour</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="frequency" value="daily" class="mr-3">
                                <span class="text-sm text-gray-700">Daily - Send a daily digest</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" id="cancelSettingsBtn"
                            class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const filterButtons = document.querySelectorAll('.notification-filter');
            const notificationItems = document.querySelectorAll('.notification-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active filter button
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-indigo-600', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });

                    button.classList.add('active', 'bg-indigo-600', 'text-white');
                    button.classList.remove('bg-gray-100', 'text-gray-700');

                    // Filter notifications
                    const filter = button.getAttribute('data-filter');

                    notificationItems.forEach(item => {
                        if (filter === 'all') {
                            item.style.display = 'block';
                        } else if (filter === 'unread') {
                            item.style.display = item.getAttribute('data-read') ===
                                'false' ? 'block' : 'none';
                        } else {
                            item.style.display = item.getAttribute('data-type') === filter ?
                                'block' : 'none';
                        }
                    });
                });
            });

            // Mark individual notifications as read
            document.addEventListener('click', function(e) {
                if (e.target.textContent === 'Mark as Read' || e.target.closest('button')?.textContent ===
                    'Mark as Read') {
                    const notificationItem = e.target.closest('.notification-item');
                    if (notificationItem) {
                        markAsRead(notificationItem);
                    }
                }
            });

            // Mark all as read
            document.getElementById('markAllReadBtn').addEventListener('click', function() {
                const unreadItems = document.querySelectorAll('.notification-item[data-read="false"]');
                unreadItems.forEach(item => markAsRead(item));

                // Update counter
                document.getElementById('unreadCount').textContent = '0';
                showNotification('All notifications marked as read', 'success');
            });

            function markAsRead(notificationItem) {
                notificationItem.setAttribute('data-read', 'true');

                // Update visual indicators
                const unreadDot = notificationItem.querySelector(
                    '.w-2.h-2.bg-blue-500, .w-2.h-2.bg-red-500, .w-2.h-2.bg-yellow-500, .w-2.h-2.bg-purple-500, .w-2.h-2.bg-indigo-500'
                    );
                if (unreadDot) {
                    unreadDot.remove();
                }

                // Add read checkmark
                const actionArea = notificationItem.querySelector('.flex.items-center.space-x-2');
                if (actionArea && !actionArea.querySelector('.fa-check-circle')) {
                    actionArea.innerHTML =
                        '<span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">' +
                        actionArea.querySelector('span').textContent +
                        '</span><i class="fas fa-check-circle text-green-500 text-xs"></i>';
                }

                // Fade the title
                const title = notificationItem.querySelector('h3');
                if (title) {
                    title.classList.remove('text-gray-900', 'font-semibold');
                    title.classList.add('text-gray-700', 'font-medium');
                }

                // Update unread counter
                const unreadCount = parseInt(document.getElementById('unreadCount').textContent);
                if (unreadCount > 0) {
                    document.getElementById('unreadCount').textContent = (unreadCount - 1).toString();
                }
            }

            // Notification settings modal
            document.getElementById('notificationSettingsBtn').addEventListener('click', function() {
                document.getElementById('notificationSettingsModal').classList.remove('hidden');
            });

            // Close settings modal
            [document.getElementById('closeSettingsModal'), document.getElementById('cancelSettingsBtn')].forEach(
                btn => {
                    btn.addEventListener('click', () => {
                        document.getElementById('notificationSettingsModal').classList.add('hidden');
                    });
                });

            // Close modal when clicking outside
            document.getElementById('notificationSettingsModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });

            // Load more notifications
            document.getElementById('loadMoreBtn').addEventListener('click', function() {
                const btn = this;
                const originalText = btn.innerHTML;

                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                btn.disabled = true;

                // Simulate loading
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    showNotification('More notifications loaded', 'info');
                }, 1500);
            });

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

            // Auto-refresh notifications every 30 seconds
            setInterval(() => {
                // In a real app, this would fetch new notifications from the server
                console.log('Checking for new notifications...');
            }, 30000);
        });
    </script>
@endsection
