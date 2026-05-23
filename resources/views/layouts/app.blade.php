<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GOR Umbu Dapasapu')</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 font-sans text-gray-900 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white shadow">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="#" class="text-xl font-bold">GOR Umbu Dapasapu</a>
            <ul class="flex space-x-4 items-center">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="hover:text-green-300">Dashboard</a></li>
                        <li><a href="{{ route('admin.fields.index') }}" class="hover:text-green-300">Lapangan</a></li>
                        <li><a href="{{ route('admin.orders.index') }}" class="hover:text-green-300">Validasi</a></li>
                        <li><a href="{{ route('admin.reports') }}" class="hover:text-green-300">Laporan</a></li>
                    @else
                        <li><a href="{{ route('user.dashboard') }}" class="hover:text-green-300">Dashboard</a></li>
                        <li><a href="{{ route('bookings.index') }}" class="hover:text-green-300">Booking Saya</a></li>
                        <li><a href="{{ route('bookings.availability') }}" class="hover:text-green-300">Cek Jadwal</a></li>
                        <li><a href="{{ route('calendar.index') }}" class="hover:text-green-300">Kalender</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-green-300">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-green-300">Login</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4 text-center text-sm">
        &copy; {{ date('Y') }} GOR Umbu Dapasapu - Kupang
    </footer>

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>

