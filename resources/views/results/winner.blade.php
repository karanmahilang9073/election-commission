<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Election Results') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Check if there are any candidates to show --}}
                    @if ($candidates->isNotEmpty())
                        
                        {{-- Winner Section --}}
                        <div class="mb-8 p-6 bg-yellow-100 border-2 border-yellow-400 rounded-lg text-center">
                            <h3 class="text-sm font-semibold uppercase text-yellow-700">WINNER</h3>
                            <p class="text-4xl font-bold">{{ $candidates->first()->name }}</p>
                            <p class="text-xl text-yellow-800">with {{ $candidates->first()->votes_count }} votes</p>
                        </div>

                        {{-- Full Ranking --}}
                        <h4 class="text-lg font-semibold mb-4">Full Results:</h4>
                        <ul class="space-y-4">
                            @foreach ($candidates as $candidate)
                                <li class="p-4 border rounded-md flex justify-between items-center @if ($loop->first) bg-green-50 @endif">
                                    <div>
                                        <p class="font-bold text-lg">{{ $loop->iteration }}. {{ $candidate->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $candidate->party }}</p>
                                    </div>
                                    <div class="font-bold text-xl">
                                        {{ $candidate->votes_count }} Votes
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                    @else
                        <p>No votes have been cast yet.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>