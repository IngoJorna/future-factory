<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Vehicle') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Vehicle Type Selection Form -->
                    <form method="GET" action="{{ route('dashboard.monteur.vehicle.create') }}" class="mb-6">
                        <div>
                            <x-input-label for="vehicle_type" :value="__('Vehicle Type')" />
                            <select name="vehicle_type" id="vehicle_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                                <option value="">Select a vehicle type</option>
                                <option value="step" {{ $selectedVehicleType === 'step' ? 'selected' : '' }}>Step</option>
                                <option value="fiets" {{ $selectedVehicleType === 'fiets' ? 'selected' : '' }}>Fiets</option>
                                <option value="scooter" {{ $selectedVehicleType === 'scooter' ? 'selected' : '' }}>Scooter</option>
                                <option value="personenauto" {{ $selectedVehicleType === 'personenauto' ? 'selected' : '' }}>Personenauto</option>
                                <option value="vrachtwagen" {{ $selectedVehicleType === 'vrachtwagen' ? 'selected' : '' }}>Vrachtwagen</option>
                                <option value="bus" {{ $selectedVehicleType === 'bus' ? 'selected' : '' }}>Bus</option>
                            </select>
                        </div>
                    </form>

                    @if($selectedVehicleType)
                        <form method="POST" action="{{ route('dashboard.monteur.vehicle.store') }}" class="space-y-6">
                            @csrf
                            <input type="hidden" name="vehicle_type" value="{{ $selectedVehicleType }}">

                            <!-- Vehicle Name -->
                            <div>
                                <x-input-label for="name" :value="__('Vehicle Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Customer Selection -->
                            <div>
                                <x-input-label for="user_id" :value="__('Customer')" />
                                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select a customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                            </div>

                            <!-- Module Selection -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium">Select Modules</h3>

                                <!-- Chassis Module -->
                                <div>
                                    <x-input-label for="chassis_module_id" :value="__('Chassis Module')" />
                                    <select name="chassis_module_id" id="chassis_module_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select a chassis module</option>
                                        @foreach($modules['chassis'] ?? [] as $module)
                                            <option value="{{ $module->id }}">
                                                {{ $module->name }} - Price: €{{ $module->price }} - Montage Time: {{ $module->montage_time }}h
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('chassis_module_id')" class="mt-2" />
                                </div>

                                <!-- Engine Module -->
                                <div>
                                    <x-input-label for="engine_module_id" :value="__('Engine Module')" />
                                    <select name="engine_module_id" id="engine_module_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select an engine module</option>
                                        @foreach($modules['engine'] ?? [] as $module)
                                            <option value="{{ $module->id }}">
                                                {{ $module->name }} - Price: €{{ $module->price }} - Montage Time: {{ $module->montage_time }}h
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('engine_module_id')" class="mt-2" />
                                </div>

                                <!-- Wheel Module -->
                                <div>
                                    <x-input-label for="wheel_module_id" :value="__('Wheel Module')" />
                                    <select name="wheel_module_id" id="wheel_module_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select a wheel module</option>
                                        @foreach($modules['wheel'] ?? [] as $module)
                                            <option value="{{ $module->id }}">
                                                {{ $module->name }} - Price: €{{ $module->price }} - Montage Time: {{ $module->montage_time }}h
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('wheel_module_id')" class="mt-2" />
                                </div>

                                <!-- Steering Module -->
                                <div>
                                    <x-input-label for="steering_module_id" :value="__('Steering Module')" />
                                    <select name="steering_module_id" id="steering_module_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select a steering module</option>
                                        @foreach($modules['steering'] ?? [] as $module)
                                            <option value="{{ $module->id }}">
                                                {{ $module->name }} - Price: €{{ $module->price }} - Montage Time: {{ $module->montage_time }}h
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('steering_module_id')" class="mt-2" />
                                </div>

                                <!-- Seat Module -->
                                <div>
                                    <x-input-label for="seat_module_id" :value="__('Seat Module')" />
                                    <select name="seat_module_id" id="seat_module_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select a seat module</option>
                                        @foreach($modules['seat'] ?? [] as $module)
                                            <option value="{{ $module->id }}">
                                                {{ $module->name }} - Price: €{{ $module->price }} - Montage Time: {{ $module->montage_time }}h
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('seat_module_id')" class="mt-2" />
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Create Vehicle') }}</x-primary-button>
                                <a href="{{ route('dashboard.monteur') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="text-center text-gray-500">
                            Please select a vehicle type to continue
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 