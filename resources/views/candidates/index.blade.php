<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Election Candidates') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">



                {{-- This will display the success or error messages --}}
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-200 text-red-800 rounded">
                            {{ session('error') }}
                        </div>
                    @endif




                    
                    {{-- This will loop through each candidate and display their info --}}
                @forelse ($candidates as $candidate)
                    <div class="mb-4 p-4 border rounded flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold">{{ $candidate->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $candidate->party }}</p>
                            <p class="mt-2">{{ $candidate->bio }}</p>
                        </div>
                        
                        {{-- This is the new form and button for voting --}}
                        <div>
                            <form method="POST" action="{{ route('votes.store', $candidate) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Vote
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    {{-- This message will show if there are no candidates in the database --}}
                    <p>There are no candidates listed at the moment.</p>
                @endforelse

                </div>
            </div>
        </div>
    </div>
</x-app-layout>