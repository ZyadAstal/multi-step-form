<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Step 1 of 3 — Basic Information
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6 p-6 bg-white rounded shadow">
        <form method="POST" action="{{ route('form.store', 1) }}">
            @csrf


            <div class="mb-4">
                <label class="block font-semibold mb-1" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ $data['step1']['name'] ?? '' }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>
                @error('name')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="mb-4">
                <label class="block font-semibold mb-1" for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ $data['step1']['email'] ?? '' }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    required>
                @error('email')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="text-center mt-6">
                <button type="submit"
                    class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold shadow hover:bg-blue-700 transition-colors duration-300 focus:outline-none">
                    Next
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
