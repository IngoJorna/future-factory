<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vehicle Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">{{ $vehicle->name }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Chassis Module -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-lg mb-2">Chassis</h4>
                            <p class="text-gray-600">{{ $vehicle->chassisModule->name }}</p>
                            @if($vehicle->chassisModule->image)
                                <img src="{{ $vehicle->chassisModule->image }}" alt="Chassis" class="mt-2 w-full h-48 object-cover rounded">
                            @endif
                            <p class="mt-2 font-medium">€{{ number_format($vehicle->chassisModule->price, 2) }}</p>
                        </div>

                        <!-- Engine Module -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-lg mb-2">Engine</h4>
                            <p class="text-gray-600">{{ $vehicle->engineModule->name }}</p>
                            @if($vehicle->engineModule->image)
                                <img src="{{ $vehicle->engineModule->image }}" alt="Engine" class="mt-2 w-full h-48 object-cover rounded">
                            @endif
                            <p class="mt-2 font-medium">€{{ number_format($vehicle->engineModule->price, 2) }}</p>
                        </div>

                        <!-- Wheel Module -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-lg mb-2">Wheels</h4>
                            <p class="text-gray-600">{{ $vehicle->wheelModule->name }}</p>
                            @if($vehicle->wheelModule->image)
                                <img src="{{ $vehicle->wheelModule->image }}" alt="Wheels" class="mt-2 w-full h-48 object-cover rounded">
                            @endif
                            <p class="mt-2 font-medium">€{{ number_format($vehicle->wheelModule->price, 2) }}</p>
                        </div>

                        <!-- Steering Module -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-lg mb-2">Steering</h4>
                            <p class="text-gray-600">{{ $vehicle->steeringModule->name }}</p>
                            @if($vehicle->steeringModule->image)
                                <img src="{{ $vehicle->steeringModule->image }}" alt="Steering" class="mt-2 w-full h-48 object-cover rounded">
                            @endif
                            <p class="mt-2 font-medium">€{{ number_format($vehicle->steeringModule->price, 2) }}</p>
                        </div>

                        <!-- Seat Module -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-semibold text-lg mb-2">Seats</h4>
                            <p class="text-gray-600">{{ $vehicle->seatModule->name }}</p>
                            @if($vehicle->seatModule->image)
                                <img src="{{ $vehicle->seatModule->image }}" alt="Seats" class="mt-2 w-full h-48 object-cover rounded">
                            @endif
                            <p class="mt-2 font-medium">€{{ number_format($vehicle->seatModule->price, 2) }}</p>
                        </div>
                    </div>

                    <!-- Total Price -->
                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-xl font-bold">Total Price: €{{ number_format($totalPrice, 2) }}</h4>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('dashboard.monteur') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Back to Vehicle List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 