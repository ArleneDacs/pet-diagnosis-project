<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pet Diagnosis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Admin Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">🐾 Admin Panel</h1>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.consultations') }}" 
                           class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('admin.consultations') ? 'bg-blue-700' : '' }}">
                            Consultations
                        </a>
                        <a href="{{ route('admin.feedback') }}" 
                           class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('admin.feedback') ? 'bg-blue-700' : '' }}">
                            Feedback
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Admin User</span>
                    <a href="{{ route('diagnosis.index') }}" 
                       class="bg-green-600 px-3 py-2 rounded hover:bg-green-700">
                        View Site
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 px-3 py-2 rounded hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    <script>
        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.fixed');
            flashMessages.forEach(msg => msg.remove());
        }, 5000);
    </script>
</body>
</html>