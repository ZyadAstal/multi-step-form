<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-10 space-y-6">

        @if (!$userForm)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded shadow-md text-center">
                <h3 class="text-lg font-semibold mb-2">Fill Out Your Form</h3>
                <p>Click the button below to start filling out your information.</p>
                <div class="text-center mt-6">
                    <a href="{{ route('form.show', 1) }}"
                        style="
                            display: inline-block;
                            background-color: #2563eb;
                            color: white;
                            padding: 10px 25px;
                            border-radius: 8px;
                            font-size: 18px;
                            font-weight: 600;
                            text-decoration: none;
                            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
                        ">
                        ✏️ Fill Form
                    </a>
                </div>
            </div>
        @else
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-6 rounded shadow-md text-center">
                <h3 class="text-lg font-semibold mb-2">Form Completed</h3>
                <p>You can edit your information by clicking the button below.</p>
                <div class="text-center mt-6">
                    <a href="{{ route('form.show', 1) }}"
                        style="
                            display: inline-block;
                            background-color: #2563eb;
                            color: white;
                            padding: 10px 25px;
                            border-radius: 8px;
                            font-size: 18px;
                            font-weight: 600;
                            text-decoration: none;
                            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
                        ">
                        ✏️ Edit Form
                    </a>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
