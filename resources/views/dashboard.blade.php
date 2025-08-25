<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body>
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-800">{{ config('app.name', 'Laravel') }}</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ Auth::user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-tachometer-alt mr-3 text-indigo-600"></i>
                    Dashboard
                </h2>
                <p class="text-gray-600">Welcome to your personal dashboard!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Posts</h3>
                            <p class="text-2xl font-bold">12</p>
                        </div>
                        <i class="fas fa-file-alt text-3xl opacity-80"></i>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Messages</h3>
                            <p class="text-2xl font-bold">5</p>
                        </div>
                        <i class="fas fa-envelope text-3xl opacity-80"></i>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Profile</h3>
                            <p class="text-sm">Complete</p>
                        </div>
                        <i class="fas fa-user text-3xl opacity-80"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        <i class="fas fa-chart-line mr-2 text-indigo-600"></i>
                        Recent Activity
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center p-3 bg-white rounded-lg shadow-sm">
                            <i class="fas fa-plus-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">Created a new post</span>
                            <span class="ml-auto text-sm text-gray-500">2 hours ago</span>
                        </div>
                        <div class="flex items-center p-3 bg-white rounded-lg shadow-sm">
                            <i class="fas fa-edit text-blue-500 mr-3"></i>
                            <span class="text-gray-700">Updated profile information</span>
                            <span class="ml-auto text-sm text-gray-500">1 day ago</span>
                        </div>
                        <div class="flex items-center p-3 bg-white rounded-lg shadow-sm">
                            <i class="fas fa-comment text-purple-500 mr-3"></i>
                            <span class="text-gray-700">Received a new message</span>
                            <span class="ml-auto text-sm text-gray-500">2 days ago</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        <i class="fas fa-link mr-2 text-indigo-600"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="/posts" class="flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition duration-200">
                            <i class="fas fa-list text-blue-500 mr-3"></i>
                            <span class="text-gray-700">View All Posts</span>
                            <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
                        </a>
                        <a href="/create" class="flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition duration-200">
                            <i class="fas fa-plus text-green-500 mr-3"></i>
                            <span class="text-gray-700">Create New Post</span>
                            <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
                        </a>
                        <a href="/message" class="flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition duration-200">
                            <i class="fas fa-envelope text-purple-500 mr-3"></i>
                            <span class="text-gray-700">View Messages</span>
                            <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>