<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Candidate') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200 dark:border-gray-700">
                <div class="p-6 lg:p-10 text-gray-900 dark:text-gray-100">

                    <!-- Form for adding a new candidate -->
                    <form method="POST" action="{{ route('candidates.store') }}">
                        @csrf

                        <!-- Candidate Name -->
                        <div class="mb-6">
                            <x-input-label for="name" :value="__('Candidate Name')" />
                            <x-text-input id="name" class="block mt-2 w-full rounded-lg" type="text" name="name" :value="old('name')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Political Party -->
                        <div class="mb-6">
                            <x-input-label for="party" :value="__('Political Party')" />
                            <x-text-input id="party" class="block mt-2 w-full rounded-lg" type="text" name="party" :value="old('party')" required />
                            <x-input-error :messages="$errors->get('party')" class="mt-2" />
                        </div>

                        <!-- Biography -->
                        <div class="mb-6">
                            <x-input-label for="bio" :value="__('Biography')" />
                            <textarea name="bio" id="bio" class="block mt-2 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 rounded-lg shadow-sm" rows="5" required>{{ old('bio') }}</textarea>
                            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end">
                            <x-primary-button class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg shadow-md font-bold transition duration-150 ease-in-out">
                                {{ __('Add Candidate') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
