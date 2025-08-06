<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Logging Configuration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #2196F3;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-cogs text-blue-600 mr-3"></i>
                Request Logging Configuration
            </h1>
            <p class="text-gray-600">Manage your Laravel request logging settings and monitor application activity.</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-database text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Logs</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_logs']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-calendar-day text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Today's Logs</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['today_logs']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Avg Response Time</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ round($stats['avg_response_time'] ?? 0, 1) }}ms</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-exclamation-triangle text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Errors</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['error_count']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Configuration Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            <i class="fas fa-sliders-h mr-2 text-blue-600"></i>
                            Configuration Settings
                        </h2>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('request-logging.update') }}" method="POST">
                            @csrf
                            
                            <!-- Master Toggle -->
                            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900">Request Logging Status</h3>
                                        <p class="text-sm text-gray-600">Enable or disable request logging globally</p>
                                    </div>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="enabled" {{ $config['enabled'] ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>

                            <!-- Basic Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Log Request Body
                                    </label>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="log_request_body" {{ $config['log_request_body'] ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-1">Capture request payload data</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Log Response Body
                                    </label>
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="log_response_body" {{ $config['log_response_body'] ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-1">Capture response content</p>
                                </div>
                            </div>

                            <!-- Numeric Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Max Body Length
                                    </label>
                                    <input type="number" name="max_body_length" value="{{ $config['max_body_length'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Maximum characters to log</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Min Response Time (ms)
                                    </label>
                                    <input type="number" name="min_response_time_ms" value="{{ $config['min_response_time_ms'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Only log requests slower than this</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Cleanup After (days)
                                    </label>
                                    <input type="number" name="cleanup_after_days" value="{{ $config['cleanup_after_days'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Auto-delete old logs</p>
                                </div>
                            </div>

                            <!-- Exclusion Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Exclude Paths
                                    </label>
                                    <input type="text" name="exclude_paths" value="{{ $config['exclude_paths'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="/health, /ping, /metrics">
                                    <p class="text-xs text-gray-500 mt-1">Comma-separated paths</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Exclude Methods
                                    </label>
                                    <input type="text" name="exclude_methods" value="{{ $config['exclude_methods'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="OPTIONS, HEAD">
                                    <p class="text-xs text-gray-500 mt-1">Comma-separated HTTP methods</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Exclude Status Codes
                                    </label>
                                    <input type="text" name="exclude_status_codes" value="{{ $config['exclude_status_codes'] }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="404, 405">
                                    <p class="text-xs text-gray-500 mt-1">Comma-separated status codes</p>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition duration-200">
                                    <i class="fas fa-save mr-2"></i>
                                    Save Configuration
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Logs -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            <i class="fas fa-bolt mr-2 text-green-600"></i>
                            Quick Actions
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="{{ route('request-logging.toggle') }}" 
                           class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-md transition duration-200">
                            <i class="fas fa-toggle-on mr-2"></i>
                            {{ $config['enabled'] ? 'Disable' : 'Enable' }} Logging
                        </a>
                        
                        <a href="{{ route('request-logging.cleanup') }}" 
                           class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white text-center py-3 px-4 rounded-md transition duration-200">
                            <i class="fas fa-broom mr-2"></i>
                            Run Cleanup
                        </a>
                        
                        <a href="{{ route('request-logging.clear') }}" 
                           class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-3 px-4 rounded-md transition duration-200"
                           onclick="return confirm('Are you sure you want to clear all logs? This action cannot be undone.')">
                            <i class="fas fa-trash mr-2"></i>
                            Clear All Logs
                        </a>
                    </div>
                </div>

                <!-- Recent Logs -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            <i class="fas fa-history mr-2 text-purple-600"></i>
                            Recent Logs
                        </h2>
                    </div>
                    <div class="p-6">
                        @if($recentLogs->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentLogs as $log)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-md">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2">
                                                <span class="px-2 py-1 text-xs font-medium rounded 
                                                    @if($log->method === 'GET') bg-green-100 text-green-800
                                                    @elseif($log->method === 'POST') bg-blue-100 text-blue-800
                                                    @elseif($log->method === 'PUT') bg-yellow-100 text-yellow-800
                                                    @elseif($log->method === 'DELETE') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ $log->method }}
                                                </span>
                                                <span class="px-2 py-1 text-xs font-medium rounded 
                                                    @if($log->status_code >= 200 && $log->status_code < 300) bg-green-100 text-green-800
                                                    @elseif($log->status_code >= 400) bg-red-100 text-red-800
                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                                    {{ $log->status_code }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1 truncate">{{ $log->url }}</p>
                                            <p class="text-xs text-gray-500">{{ $log->response_time_ms }}ms • {{ $log->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No logs found</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-gray-500">
            <p>Laravel Request Logging Middleware • Configuration UI</p>
        </div>
    </div>

    <script>
        // Auto-refresh page every 30 seconds to update statistics
        setTimeout(function() {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html> 