<header class="bg-white shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-3">
                    <div class="text-2xl font-bold text-blue-600">
                        PFI Mega Life
                    </div>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
                <a href="#about" class="text-gray-700 hover:text-blue-600 font-medium transition">About Us</a>
                <a href="#products" class="text-gray-700 hover:text-blue-600 font-medium transition">Products</a>
                <a href="#funds" class="text-gray-700 hover:text-blue-600 font-medium transition">Unit Performance</a>
                <a href="#contact" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                        Admin Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Login</a>
                @endauth
            </div>

            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <div class="flex flex-col space-y-3">
                <a href="/" class="text-gray-700 hover:text-blue-600 font-medium transition">Home</a>
                <a href="#about" class="text-gray-700 hover:text-blue-600 font-medium transition">About Us</a>
                <a href="#products" class="text-gray-700 hover:text-blue-600 font-medium transition">Products</a>
                <a href="#funds" class="text-gray-700 hover:text-blue-600 font-medium transition">Unit Performance</a>
                <a href="#contact" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary inline-block text-center">Admin Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Login</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    });
</script>
