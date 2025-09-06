<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Your Voting Status') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    
                    @if ($hasVoted)
                        <h3 class="text-2xl font-bold text-green-600">You have already voted!</h3>
                        <p class="mt-2">Thank you for participating in the election.</p>
                    @else
                        <h3 class="text-2xl font-bold text-gray-800">You have not voted yet.</h3>
                        <p class="mt-2">
                            Please visit the 
                            <a href="{{ route('candidates.index') }}" class="text-blue-600 hover:underline">Candidates Page</a> 
                            to cast your vote.
                        </p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>