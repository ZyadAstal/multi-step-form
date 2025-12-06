<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Step 2 of 3 — Preferences
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6 p-6 bg-white rounded shadow">
        <form method="POST" action="{{ route('form.store', 2) }}">
            @csrf


            <div class="mb-4">
                <label class="block font-semibold mb-1" for="favorite_color">Favorite Color</label>
                <input type="text" name="favorite_color" id="favorite_color"
                    value="{{ $data['step2']['favorite_color'] ?? '' }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>
                @error('favorite_color')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="mb-4">
                <label class="block font-semibold mb-1" for="hobby">Hobby</label>
                <input type="text" name="hobby" id="hobby" value="{{ $data['step2']['hobby'] ?? '' }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>
                @error('hobby')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="mt-6 flex gap-4 justify-center">
                <a href="{{ route('form.show', 1) }}"
                    class="bg-gray-500 text-white px-8 py-3 rounded-lg font-semibold shadow hover:bg-gray-600 transition-colors duration-300 text-center">
                    Previous
                </a>


                <button type="submit"
                    class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold shadow hover:bg-blue-700 transition-colors duration-300 focus:outline-none">
                    Next
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
