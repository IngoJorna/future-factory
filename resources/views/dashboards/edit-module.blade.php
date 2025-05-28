<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Module') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('dashboard.inkoper.module.update', $module) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $module->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" :value="old('price', $module->price)" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="montage_time" :value="__('Montage Time (hours)')" />
                            <x-text-input id="montage_time" name="montage_time" type="number" step="0.1" class="mt-1 block w-full" :value="old('montage_time', $module->montage_time)" required />
                            <x-input-error :messages="$errors->get('montage_time')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="vehicle_type" :value="__('Vehicle Type')" />
                            <select name="vehicle_type" id="vehicle_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">Select vehicle type</option>
                                <option value="step" {{ old('vehicle_type', $module->vehicle_type) === 'step' ? 'selected' : '' }}>Step</option>
                                <option value="fiets" {{ old('vehicle_type', $module->vehicle_type) === 'fiets' ? 'selected' : '' }}>Fiets</option>
                                <option value="scooter" {{ old('vehicle_type', $module->vehicle_type) === 'scooter' ? 'selected' : '' }}>Scooter</option>
                                <option value="personenauto" {{ old('vehicle_type', $module->vehicle_type) === 'personenauto' ? 'selected' : '' }}>Personenauto</option>
                                <option value="vrachtwagen" {{ old('vehicle_type', $module->vehicle_type) === 'vrachtwagen' ? 'selected' : '' }}>Vrachtwagen</option>
                                <option value="bus" {{ old('vehicle_type', $module->vehicle_type) === 'bus' ? 'selected' : '' }}>Bus</option>
                            </select>
                            <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                        </div>

                        @if($module->type === 'chassis')
                            <div>
                                <x-input-label for="wheel_amount" :value="__('Number of Wheels')" />
                                <x-text-input id="wheel_amount" name="wheel_amount" type="number" class="mt-1 block w-full" :value="old('wheel_amount', $module->chassisModule->wheel_amount)" required />
                                <x-input-error :messages="$errors->get('wheel_amount')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="width" :value="__('Width (cm)')" />
                                <x-text-input id="width" name="width" type="number" step="0.1" class="mt-1 block w-full" :value="old('width', $module->chassisModule->width)" required />
                                <x-input-error :messages="$errors->get('width')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="height" :value="__('Height (cm)')" />
                                <x-text-input id="height" name="height" type="number" step="0.1" class="mt-1 block w-full" :value="old('height', $module->chassisModule->height)" required />
                                <x-input-error :messages="$errors->get('height')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="length" :value="__('Length (cm)')" />
                                <x-text-input id="length" name="length" type="number" step="0.1" class="mt-1 block w-full" :value="old('length', $module->chassisModule->length)" required />
                                <x-input-error :messages="$errors->get('length')" class="mt-2" />
                            </div>
                        @elseif($module->type === 'engine')
                            <div>
                                <x-input-label for="engine_type" :value="__('Engine Type')" />
                                <select name="engine_type" id="engine_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select engine type</option>
                                    <option value="electric" {{ old('engine_type', $module->engineModule->type) === 'electric' ? 'selected' : '' }}>Electric</option>
                                    <option value="combustion" {{ old('engine_type', $module->engineModule->type) === 'combustion' ? 'selected' : '' }}>Combustion</option>
                                    <option value="hybrid" {{ old('engine_type', $module->engineModule->type) === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                                <x-input-error :messages="$errors->get('engine_type')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="power" :value="__('Power (kW)')" />
                                <x-text-input id="power" name="power" type="number" step="0.1" class="mt-1 block w-full" :value="old('power', $module->engineModule->power)" required />
                                <x-input-error :messages="$errors->get('power')" class="mt-2" />
                            </div>
                        @elseif($module->type === 'wheel')
                            <div>
                                <x-input-label for="wheel_type" :value="__('Wheel Type')" />
                                <select name="wheel_type" id="wheel_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select wheel type</option>
                                    <option value="alloy" {{ old('wheel_type', $module->wheelModule->wheel_type) === 'alloy' ? 'selected' : '' }}>Alloy</option>
                                    <option value="steel" {{ old('wheel_type', $module->wheelModule->wheel_type) === 'steel' ? 'selected' : '' }}>Steel</option>
                                    <option value="carbon" {{ old('wheel_type', $module->wheelModule->wheel_type) === 'carbon' ? 'selected' : '' }}>Carbon</option>
                                </select>
                                <x-input-error :messages="$errors->get('wheel_type')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="diameter" :value="__('Diameter (inches)')" />
                                <x-text-input id="diameter" name="diameter" type="number" step="0.1" class="mt-1 block w-full" :value="old('diameter', $module->wheelModule->diameter)" required />
                                <x-input-error :messages="$errors->get('diameter')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="amount" :value="__('Number of Wheels')" />
                                <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" :value="old('amount', $module->wheelModule->amount)" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>
                        @elseif($module->type === 'steering')
                            <div>
                                <x-input-label for="shape" :value="__('Shape')" />
                                <select name="shape" id="shape" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select shape</option>
                                    <option value="round" {{ old('shape', $module->steeringModule->shape) === 'round' ? 'selected' : '' }}>Round</option>
                                    <option value="sport" {{ old('shape', $module->steeringModule->shape) === 'sport' ? 'selected' : '' }}>Sport</option>
                                    <option value="flat" {{ old('shape', $module->steeringModule->shape) === 'flat' ? 'selected' : '' }}>Flat</option>
                                </select>
                                <x-input-error :messages="$errors->get('shape')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="special_modifications" :value="__('Special Modifications')" />
                                <x-text-input id="special_modifications" name="special_modifications" type="text" class="mt-1 block w-full" :value="old('special_modifications', $module->steeringModule->special_modifications)" />
                                <x-input-error :messages="$errors->get('special_modifications')" class="mt-2" />
                            </div>
                        @elseif($module->type === 'seat')
                            <div>
                                <x-input-label for="amount" :value="__('Number of Seats')" />
                                <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" :value="old('amount', $module->seatModule->amount)" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="material" :value="__('Material')" />
                                <select name="material" id="material" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Select material</option>
                                    <option value="leather" {{ old('material', $module->seatModule->material) === 'leather' ? 'selected' : '' }}>Leather</option>
                                    <option value="fabric" {{ old('material', $module->seatModule->material) === 'fabric' ? 'selected' : '' }}>Fabric</option>
                                    <option value="synthetic" {{ old('material', $module->seatModule->material) === 'synthetic' ? 'selected' : '' }}>Synthetic</option>
                                </select>
                                <x-input-error :messages="$errors->get('material')" class="mt-2" />
                            </div>
                        @endif

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Update Module') }}</x-primary-button>
                            <a href="{{ route('dashboard.inkoper') }}" class="text-gray-600 hover:text-gray-900">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 