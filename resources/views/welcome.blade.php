<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" /> {{-- Added 700 for bolder text --}}
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */@layer theme{:root,:host{...}}
            </style>
        @endif
        <style>
            /* Custom styles for background gradient */
            .gradient-bg {
                background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); /* Light blue-grey gradient */
            }
            @media (prefers-color-scheme: dark) {
                .dark .gradient-bg {
                    background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%); /* Darker gradient for dark mode */
                }
            }
        </style>
    </head>
    <body class="gradient-bg text-gray-900 dark:text-gray-100 flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-['Instrument_Sans']">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-md shadow-md text-sm font-medium transition duration-150 ease-in-out"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-2 text-blue-600 bg-white hover:bg-gray-100 border border-blue-600 rounded-md shadow-sm text-sm font-medium transition duration-150 ease-in-out dark:bg-gray-700 dark:text-blue-300 dark:border-blue-300 dark:hover:bg-gray-600"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-md shadow-md text-sm font-medium transition duration-150 ease-in-out"
                            >
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="flex items-center justify-center w-full lg:grow">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-8 md:p-12 text-center max-w-2xl w-full transform transition duration-500 hover:scale-105">
                <h1 class="text-5xl font-extrabold text-blue-700 dark:text-blue-400 mb-4 leading-tight">
                    Secure & Transparent Elections
                </h1>
                <p class="mt-4 text-xl text-gray-700 dark:text-gray-300 leading-relaxed">
                    Welcome to the Official Election Commission Portal. Your reliable source for electoral information and participation.
                </p>
                <p class="mt-6 text-lg text-gray-600 dark:text-gray-400">
                    Please use the links above to **Log in** or **Register** to access our services.
                </p>

                {{-- Optional: Add some engaging elements here, like an icon or graphic --}}
                <div class="mt-8 flex justify-center">
                    <svg class="w-24 h-24 text-blue-500 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.001 12.001 0 003 12c0 2.753 1.197 5.273 3.318 7.086A12.001 12.001 0 0012 21c2.253 0 4.346-.631 6.182-1.724a12.001 12.001 0 003.318-7.086c0-2.753-1.197-5.273-3.318-7.086z"></path>
                    </svg>
                </div>

                {{-- You can add more sections here, e.g., "About Us", "Latest News" --}}
                <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-500 text-sm">
                    Empowering democracy through technology and transparency.
                </div>
            </div>
        </main>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div> {{-- This is a spacing element, keep it or remove if not needed --}}
        @endif
    </body>
</html>