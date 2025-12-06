<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Completed
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">

        <h2 class="text-2xl font-bold text-center text-green-600">Form Completed Successfully 🎉</h2>
        <p class="mt-2 text-center text-gray-700">Your data has been saved successfully.</p>


        <div class="mt-8 space-y-4">
            <div class="bg-gray-50 p-4 rounded border hover:bg-gray-100 transition-colors">
                <p class="font-semibold text-gray-700">Name</p>
                <p class="text-gray-900 text-sm">{{ $userForm->name }}</p>
            </div>


            <div class="bg-gray-50 p-4 rounded border hover:bg-gray-100 transition-colors">
                <p class="font-semibold text-gray-700">Email</p>
                <p class="text-gray-900 text-sm">{{ $userForm->email }}</p>
            </div>


            <div class="bg-gray-50 p-4 rounded border hover:bg-gray-100 transition-colors">
                <p class="font-semibold text-gray-700">Favorite Color</p>
                <p class="text-gray-900 text-sm">{{ $userForm->favorite_color }}</p>
            </div>


            <div class="bg-gray-50 p-4 rounded border hover:bg-gray-100 transition-colors">
                <p class="font-semibold text-gray-700">Hobby</p>
                <p class="text-gray-900 text-sm">{{ $userForm->hobby }}</p>
            </div>


            <div class="bg-gray-50 p-4 rounded border hover:bg-gray-100 transition-colors">
                <p class="font-semibold text-gray-700">Notes</p>
                <p class="text-gray-900 text-sm">{{ $userForm->notes }}</p>
            </div>
        </div>


        <div class="text-center mt-10">
            <a href="{{ route('form.show', 1) }}"
                class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg text-lg font-semibold shadow-md hover:bg-blue-700 transition-colors duration-300 focus:outline-none">
                ✏️ Edit Form
            </a>
        </div>
    </div>
</x-app-layout>
