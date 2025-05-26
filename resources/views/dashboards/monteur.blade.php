<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Monteur Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Vehicles:</h3>
                        <a href="{{ route('dashboard.monteur.vehicle.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Create Vehicle
                        </a>
                    </div>
                    <div class="space-y-4">
                        @forelse($vehicles as $vehicle)
                            <a href="{{ route('dashboard.monteur.vehicle', $vehicle) }}" class="block">
                                <div class="border p-4 rounded-lg hover:bg-gray-50 w-full">
                                    <h4 class="font-medium text-lg">{{ $vehicle->name }}</h4>
                                </div>
                            </a>
                        @empty
                            <div class="text-center text-gray-500">
                                No vehicles found
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>