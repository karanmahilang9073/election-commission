<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Election Results') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 lg:p-10 text-gray-900 dark:text-gray-100">

                    {{-- Check if there are any candidates to show --}}
                    @if ($candidates->isNotEmpty())
                        @php
                            $totalVotes = $candidates->sum('votes_count');
                            $winner = $candidates->first();
                        @endphp

                        {{-- Winner Section --}}
                        <div class="mb-8 p-8 bg-yellow-50 dark:bg-yellow-900/50 rounded-lg text-center shadow-lg border border-yellow-300 dark:border-yellow-700">
                            <h3 class="text-xl font-semibold uppercase text-yellow-700 dark:text-yellow-300">Winner</h3>
                            <p class="text-5xl font-extrabold text-yellow-800 dark:text-yellow-200 mt-2">{{ $winner->name }}</p>
                            <p class="text-2xl text-yellow-700 dark:text-yellow-300 mt-1">with {{ $winner->votes_count }} votes</p>
                        </div>

                        {{-- Full Ranking --}}
                        <h4 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">Full Results:</h4>
                        <ul class="space-y-6">
                            @foreach ($candidates as $candidate)
                                <li class="p-6 bg-gray-50 dark:bg-gray-700 rounded-lg shadow-md border border-gray-200 dark:border-gray-600 flex flex-col md:flex-row justify-between items-start md:items-center transition-transform duration-200 hover:scale-[1.01] hover:shadow-lg">
                                    <div class="mb-4 md:mb-0 md:w-1/2">
                                        <p class="font-bold text-lg md:text-xl text-gray-800 dark:text-gray-200">
                                            {{ $loop->iteration }}. {{ $candidate->name }}
                                            @if ($loop->first)
                                                <span class="ml-2 text-sm font-semibold text-yellow-600 dark:text-yellow-400">(Winner)</span>
                                            @endif
                                        </p>
                                        <p class="text-sm md:text-md text-blue-600 dark:text-blue-400 font-semibold">{{ $candidate->party }}</p>
                                    </div>
                                    <div class="w-full md:w-1/2 md:pl-6">
                                        <div class="flex items-center justify-between">
                                            <div class="font-bold text-xl text-gray-700 dark:text-gray-300">
                                                {{ $candidate->votes_count }} Votes
                                            </div>
                                            <div class="text-lg font-bold text-gray-500 dark:text-gray-400">
                                                @if ($totalVotes > 0)
                                                    {{ number_format(($candidate->votes_count / $totalVotes) * 100, 2) }}%
                                                @else
                                                    0%
                                                @endif
                                            </div>
                                        </div>
                                        @if ($totalVotes > 0)
                                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mt-2">
                                                <div class="h-2.5 rounded-full bg-blue-600 transition-all duration-500 ease-in-out" style="width: {{ ($candidate->votes_count / $totalVotes) * 100 }}%;"></div>
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                    @else
                        <div class="text-center py-12">
                            <p class="text-2xl font-semibold text-gray-700 dark:text-gray-300">No votes have been cast yet.</p>
                            <p class="mt-2 text-gray-500 dark:text-gray-500">The election results will appear here once voting begins.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
