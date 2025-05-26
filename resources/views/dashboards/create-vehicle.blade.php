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
                    <form method="POST" action="{{ route('dashboard.monteur.vehicle.store') }}" class="space-y-6">
                        @csrf

                        <!-- Vehicle Name -->
                        <div>
                            <x-input-label for="name" :value="__('Vehicle Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Vehicle Type -->
                        <div>
                            <x-input-label for="vehicle_type" :value="__('Vehicle Type')" />
                            <select name="vehicle_type" id="vehicle_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required onchange="updateModules()">
                                <option value="">Select a vehicle type</option>
                                <option value="step">Step</option>
                                <option value="fiets">Fiets</option>
                                <option value="scooter">Scooter</option>
                                <option value="personenauto">Personenauto</option>
                                <option value="vrachtwagen">Vrachtwagen</option>
                                <option value="bus">Bus</option>
                            </select>
                            <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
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
                                        <option value="{{ $module->id }}" data-vehicle-type="{{ $module->vehicle_type }}">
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
                                        <option value="{{ $module->id }}" data-vehicle-type="{{ $module->vehicle_type }}">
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
                                        <option value="{{ $module->id }}" data-vehicle-type="{{ $module->vehicle_type }}">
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
                                        <option value="{{ $module->id }}" data-vehicle-type="{{ $module->vehicle_type }}">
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
                                        <option value="{{ $module->id }}" data-vehicle-type="{{ $module->vehicle_type }}">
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
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateModules() {
            const vehicleType = document.getElementById('vehicle_type').value;
            const moduleSelects = ['chassis_module_id', 'engine_module_id', 'wheel_module_id', 'steering_module_id', 'seat_module_id'];
            
            moduleSelects.forEach(selectId => {
                const select = document.getElementById(selectId);
                const options = select.getElementsByTagName('option');
                
                for (let option of options) {
                    if (option.value === '') continue; // Skip the default option
                    
                    if (option.dataset.vehicleType === vehicleType) {
                        option.style.display = '';
                    } else {
                        option.style.display = 'none';
                    }
                }
                
                // Reset the selection
                select.value = '';
            });
        }
    </script>
</x-app-layout> 