<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Election Candidates') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 lg:p-10 text-gray-900 dark:text-gray-100">

                    {{-- This will display the success or error messages --}}
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 rounded-lg shadow-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 rounded-lg shadow-sm font-medium">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- This will loop through each candidate and display their info in a grid --}}
                    @forelse ($candidates as $candidate)
                        <div class="mb-6 p-6 md:p-8 bg-gray-50 dark:bg-gray-700 rounded-lg shadow-md border border-gray-200 dark:border-gray-600 flex flex-col sm:flex-row justify-between items-start sm:items-center transition-transform duration-200 hover:scale-[1.01] hover:shadow-lg">
                            <div class="mb-4 sm:mb-0">
                                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $candidate->name }}</h3>
                                <p class="text-md text-blue-600 dark:text-blue-400 font-semibold">{{ $candidate->party }}</p>
                                <p class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">{{ $candidate->bio }}</p>
                            </div>
                            
                            {{-- The form and button for voting --}}
                            <div class="sm:ml-6 flex-shrink-0">
                                <form method="POST" action="{{ route('votes.store', $candidate) }}">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-full font-bold shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 transition-all duration-300">
                                        Vote for this Candidate
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        {{-- This message will show if there are no candidates in the database --}}
                        <div class="text-center py-12">
                            <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">No Candidates Found</h3>
                            <p class="mt-2 text-gray-500 dark:text-gray-500">
                                There are no candidates listed for the election at the moment. Please check back later.
                            </p>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
