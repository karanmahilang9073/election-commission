<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Voting Status') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200 dark:border-gray-700 p-6 lg:p-10 text-center">
                
                @if ($hasVoted)
                    <div class="flex flex-col items-center justify-center p-6 bg-green-50 dark:bg-green-900/50 rounded-lg border border-green-200 dark:border-green-800">
                        <svg class="w-20 h-20 text-green-600 dark:text-green-400 mb-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="text-3xl sm:text-4xl font-extrabold text-green-700 dark:text-green-300">You have already voted!</h3>
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Thank you for participating in the election and contributing to democracy.</p>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center p-6 bg-blue-50 dark:bg-blue-900/50 rounded-lg border border-blue-200 dark:border-blue-800">
                        <svg class="w-20 h-20 text-blue-600 dark:text-blue-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="text-3xl sm:text-4xl font-extrabold text-gray-800 dark:text-gray-200">You have not voted yet.</h3>
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                            Your vote is important. Please cast your vote to make a difference.
                        </p>
                        <a href="{{ route('candidates.index') }}" class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition duration-150 ease-in-out">
                            Go to Candidates Page
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
