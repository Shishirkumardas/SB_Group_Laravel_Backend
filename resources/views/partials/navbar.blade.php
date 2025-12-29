<!-- resources/views/partials/navbar.blade.php -->
<header class="border-t-4 border-red-600 bg-white shadow">
    <div class="container mx-auto flex items-center justify-between py-4 px-4">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center overflow-hidden">
                <img src="{{ asset('http://127.0.0.1:8000/images/chairman.jpg') }}" alt="SB Logo" class="w-full h-full object-cover">
            </div>
            <span class="font-bold text-xl ml-2">SB Group</span>
        </div>
        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-6 items-center">
            <a href="{{ route('home') }}" class="text-sm font-medium hover:text-red-600">Home</a>
            <a href="#sisters" class="text-sm font-medium hover:text-red-600">Sister Concerns</a>
            <a href="#industries" class="text-sm font-medium hover:text-red-600">Industries</a>
            <a href="#projects" class="text-sm font-medium hover:text-red-600">Projects</a>
            <a href="#news" class="text-sm font-medium hover:text-red-600">News & CSR</a>
            @guest
                <a href="{{ route('login') }}" class="text-sm hover:text-red-600">Login</a>
                <a href="{{ route('register') }}" class="primary-btn bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Get Started</a>
            @else
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="secondary-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Logout</button>
                </form>
            @endguest
        </nav>
        <!-- Mobile menu button -->
        <div class="md:hidden">
            <button id="mobile-menu-button" class="p-2 rounded bg-green-500 text-white focus:outline-none">
                ☰
            </button>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg px-4 pb-4">
        <a href="{{ route('home') }}" class="block py-2 hover:text-red-600">Home</a>
        <a href="#sisters" class="block py-2 hover:text-red-600">Sister Concerns</a>
        <a href="#industries" class="block py-2 hover:text-red-600">Industries</a>
        <a href="#projects" class="block py-2 hover:text-red-600">Projects</a>
        <a href="#news" class="block py-2 hover:text-red-600">News & CSR</a>
        @guest
            <a href="{{ route('login') }}" class="block py-2 hover:text-red-600">Login</a>
            <a href="{{ route('register') }}" class="block py-2 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Get Started</a>
        @else
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="block w-full text-left py-2 bg-gray-200 px-4 rounded hover:bg-gray-300">Logout</button>
            </form>
        @endguest
    </div>
    <script>
        // Toggle mobile menu
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</header>
