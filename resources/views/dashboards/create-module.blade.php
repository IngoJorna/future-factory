<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Module') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Module Type Selection Form -->
                    <form method="GET" action="{{ route('dashboard.inkoper.module.create') }}" class="mb-6">
                        <div>
                            <x-input-label for="module_type" :value="__('Module Type')" />
                            <select name="module_type" id="module_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                                <option value="">Select a module type</option>
                                <option value="chassis" {{ $selectedModuleType === 'chassis' ? 'selected' : '' }}>Chassis</option>
                                <option value="engine" {{ $selectedModuleType === 'engine' ? 'selected' : '' }}>Engine</option>
                                <option value="wheel" {{ $selectedModuleType === 'wheel' ? 'selected' : '' }}>Wheel</option>
                                <option value="steering" {{ $selectedModuleType === 'steering' ? 'selected' : '' }}>Steering</option>
                                <option value="seat" {{ $selectedModuleType === 'seat' ? 'selected' : '' }}>Seat</option>
                            </select>
                        </div>
                    </form>

                    @if($selectedModuleType)
                        <form method="POST" action="{{ route('dashboard.inkoper.module.store') }}" class="space-y-6">
                            @csrf
                            <input type="hidden" name="module_type" value="{{ $selectedModuleType }}">

                            <!-- Module Name -->
                            <div>
                                <x-input-label for="name" :value="__('Module Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Price (€)')" />
                                <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Montage Time -->
                            <div>
                                <x-input-label for="montage_time" :value="__('Montage Time (hours)')" />
                                <x-text-input id="montage_time" name="montage_time" type="number" step="0.5" class="mt-1 block w-full" required />
                                <x-input-error :messages="$errors->get('montage_time')" class="mt-2" />
                            </div>

                            <!-- Vehicle Type (for all modules) -->
                            <div>
                                <x-input-label for="vehicle_type" :value="__('Vehicle Type')" />
                                <select name="vehicle_type" id="vehicle_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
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

                            <!-- Type-specific Fields -->
                            @if($selectedModuleType === 'chassis')
                                <div>
                                    <x-input-label for="wheel_amount" :value="__('Number of Wheels')" />
                                    <x-text-input id="wheel_amount" name="wheel_amount" type="number" class="mt-1 block w-full" required />
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="width" :value="__('Width (cm)')" />
                                        <x-text-input id="width" name="width" type="number" class="mt-1 block w-full" required />
                                    </div>
                                    <div>
                                        <x-input-label for="height" :value="__('Height (cm)')" />
                                        <x-text-input id="height" name="height" type="number" class="mt-1 block w-full" required />
                                    </div>
                                    <div>
                                        <x-input-label for="length" :value="__('Length (cm)')" />
                                        <x-text-input id="length" name="length" type="number" class="mt-1 block w-full" required />
                                    </div>
                                </div>
                            @elseif($selectedModuleType === 'engine')
                                <div>
                                    <x-input-label for="engine_type" :value="__('Engine Type')" />
                                    <select name="engine_type" id="engine_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select engine type</option>
                                        <option value="electric">Electric</option>
                                        <option value="combustion">Combustion</option>
                                        <option value="hybrid">Hybrid</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="power" :value="__('Power (kW)')" />
                                    <x-text-input id="power" name="power" type="number" step="0.1" class="mt-1 block w-full" required />
                                </div>
                            @elseif($selectedModuleType === 'wheel')
                                <div>
                                    <x-input-label for="wheel_type" :value="__('Wheel Type')" />
                                    <select name="wheel_type" id="wheel_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select wheel type</option>
                                        <option value="alloy">Alloy</option>
                                        <option value="steel">Steel</option>
                                        <option value="carbon">Carbon</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="diameter" :value="__('Diameter (inches)')" />
                                    <x-text-input id="diameter" name="diameter" type="number" step="0.5" class="mt-1 block w-full" required />
                                </div>
                                <div>
                                    <x-input-label for="amount" :value="__('Amount')" />
                                    <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" required />
                                </div>
                            @elseif($selectedModuleType === 'steering')
                                <div>
                                    <x-input-label for="shape" :value="__('Steering Shape')" />
                                    <select name="shape" id="shape" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select steering shape</option>
                                        <option value="round">Round</option>
                                        <option value="sport">Sport</option>
                                        <option value="flat">Flat</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="special_modifications" :value="__('Special Modifications')" />
                                    <x-text-input id="special_modifications" name="special_modifications" type="text" class="mt-1 block w-full" />
                                </div>
                            @elseif($selectedModuleType === 'seat')
                                <div>
                                    <x-input-label for="amount" :value="__('Number of Seats')" />
                                    <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" required />
                                </div>
                                <div>
                                    <x-input-label for="material" :value="__('Material')" />
                                    <select name="material" id="material" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Select material</option>
                                        <option value="leather">Leather</option>
                                        <option value="fabric">Fabric</option>
                                        <option value="synthetic">Synthetic</option>
                                    </select>
                                </div>
                            @endif

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Create Module') }}</x-primary-button>
                                <a href="{{ route('dashboard.inkoper') }}" class="text-gray-600 hover:text-gray-900">
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="text-center text-gray-500">
                            Please select a module type to continue
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 