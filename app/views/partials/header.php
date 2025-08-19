<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KABZ EVENTS - Find the Best Event Vendors</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- For hamburger menu functionality -->
    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Sticky Navbar -->
    <nav class="sticky top-0 bg-white shadow-md z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-2xl font-bold text-blue-600">KABZ EVENTS</a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="/categories" class="text-gray-700 hover:text-blue-600">Categories</a>
                    <a href="/vendors" class="text-gray-700 hover:text-blue-600">Vendors</a>
                    <a href="/about" class="text-gray-700 hover:text-blue-600">About</a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button onclick="toggleMenu()" class="text-gray-700 hover:text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-4">
                    <a href="/" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="/categories" class="text-gray-700 hover:text-blue-600">Categories</a>
                    <a href="/vendors" class="text-gray-700 hover:text-blue-600">Vendors</a>
                    <a href="/about" class="text-gray-700 hover:text-blue-600">About</a>
                </div>
            </div>
        </div>
    </nav>
