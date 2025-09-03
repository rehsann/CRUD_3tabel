<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Journal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow mb-6">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="text-xl font-bold text-gray-700">Travel Journal</div>
            <div class="space-x-4">
                <a href="{{ route('destinations.index') }}" 
                   class="px-3 py-2 rounded {{ request()->is('destinations*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                   Destinations
                </a>
                <a href="{{ route('trips.index') }}" 
                   class="px-3 py-2 rounded {{ request()->is('trips*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                   Trips
                </a>
                <a href="{{ route('expenses.index') }}" 
                   class="px-3 py-2 rounded {{ request()->is('expenses*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">
                   Expenses
                </a>
            </div>
        </div>
    </nav>
    <div class="flex">
        <!-- Sidebar -->
        <aside class="bg-white w-64 min-h-screen shadow md:block hidden">
            <div class="p-4 font-bold text-gray-700">Menu</div>
            <nav class="mt-4">
                <a href="{{ route('destinations.index') }}" class="block px-4 py-2 {{ request()->is('destinations*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">Destinations</a>
                <a href="{{ route('trips.index') }}" class="block px-4 py-2 {{ request()->is('trips*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">Trips</a>
                <a href="{{ route('expenses.index') }}" class="block px-4 py-2 {{ request()->is('expenses*') ? 'bg-green-500 text-white' : 'text-gray-700 hover:bg-gray-200' }}">Expenses</a>
            </nav>
        </aside>

        <!-- Content -->
        <div class="flex-1 p-4">
            @yield('content')
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 flex-1">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-white shadow mt-6 py-4 text-center text-gray-600">
        &copy; {{ date('Y') }} Travel Journal
    </footer>

</body>
</html>
