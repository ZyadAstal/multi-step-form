<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Step 3 of 3 — Additional Notes
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6 p-6 bg-white rounded shadow">
        <form method="POST" action="{{ route('form.store', 3) }}">
            @csrf


            <div class="mb-4">
                <label class="block font-semibold mb-1" for="notes">Notes</label>
                <textarea name="notes" id="notes"
                    class="w-full border rounded h-28 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="Optional">{{ $data['step3']['notes'] ?? '' }}</textarea>
                @error('notes')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="mt-6 flex gap-4 justify-center">
                <a href="{{ route('form.show', 2) }}"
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
