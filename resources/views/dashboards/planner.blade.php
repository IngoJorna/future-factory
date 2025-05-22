<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Planner Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Welcome to the Planner Dashboard</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border p-4 rounded-lg">
                            <h4 class="font-medium mb-2">Schedule Overview</h4>
                            <p class="text-gray-600">No scheduled tasks</p>
                        </div>
                        <div class="border p-4 rounded-lg">
                            <h4 class="font-medium mb-2">Resource Allocation</h4>
                            <p class="text-gray-600">No resources assigned</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>