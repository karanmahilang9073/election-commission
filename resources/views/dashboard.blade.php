<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 lg:p-10 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row items-center justify-between mb-8">
                        <div>
                            <h3 class="text-3xl sm:text-4xl font-extrabold text-blue-600 dark:text-blue-400">
                                Welcome, {{ auth()->user()->name }}!
                            </h3>
                            <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">
                                You are logged in to the Election Commission Portal.
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            {{-- Placeholder for user profile image or icon --}}
                            <div class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                <span class="text-blue-600 dark:text-blue-400 font-bold text-2xl">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <!-- Card 1: Overview of Elections -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
                            <h4 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                                Upcoming Elections
                            </h4>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">
                                Get a quick overview of all upcoming and active elections. Stay informed about key dates and deadlines.
                            </p>
                            <a href="#" class="mt-4 inline-block text-blue-600 dark:text-blue-400 font-medium hover:underline">
                                View Details &rarr;
                            </a>
                        </div>

                        <!-- Card 2: Your Registration Status -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200">
                            <h4 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                                Your Status
                            </h4>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">
                                Check the status of your voter registration or admin profile.
                            </p>
                            {{-- The link is updated to point to the new route --}}
                            <a href="{{ route('voter.status') }}" class="mt-4 inline-block text-blue-600 dark:text-blue-400 font-medium hover:underline">
                                Check Status &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
