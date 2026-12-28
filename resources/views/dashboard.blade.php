
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3>Welcome to Restaurant Management System</h3>

                <a href="{{ route('categories.index') }}" class="btn btn-primary">
                    Manage Categories
                </a>

                <a href="{{ route('meals.index') }}" class="btn btn-success">
                    Manage Meals
                </a>

            </div>

        </div>
    </div>

</x-app-layout>
