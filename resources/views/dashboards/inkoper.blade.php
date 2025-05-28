<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inkoper Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Modules:</h3>
                        <a href="{{ route('dashboard.inkoper.module.create') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Create Module
                        </a>
                    </div>
                    <div class="space-y-4">
                        @forelse($modules as $module)
                            <div class="border p-4 rounded-lg hover:bg-gray-50">
                                <h4 class="font-medium text-lg">{{ $module->name }}</h4>
                                <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-gray-600">Type: {{ $module->type }}</p>
                                        <p class="text-gray-600">Price: €{{ number_format($module->price, 2) }}</p>
                                        <p class="text-gray-600">Montage Time: {{ $module->montage_time }}h</p>
                                    </div>
                                    <div>
                                        @if($module->chassisModule)
                                            <p class="text-gray-600">Chassis: {{ $module->chassisModule->vehicle_type }}</p>
                                        @endif
                                        @if($module->engineModule)
                                            <p class="text-gray-600">Engine: {{ $module->engineModule->type }} ({{ $module->engineModule->power }}kW)</p>
                                        @endif
                                        @if($module->wheelModule)
                                            <p class="text-gray-600">Wheels: {{ $module->wheelModule->wheel_type }} ({{ $module->wheelModule->diameter }}")</p>
                                        @endif
                                        @if($module->steeringModule)
                                            <p class="text-gray-600">Steering: {{ $module->steeringModule->shape }}</p>
                                        @endif
                                        @if($module->seatModule)
                                            <p class="text-gray-600">Seats: {{ $module->seatModule->amount }} ({{ $module->seatModule->material }})</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-4 flex justify-end">
                                    <a href="{{ route('dashboard.inkoper.module.edit', $module) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                        Edit Module
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-gray-500">
                                No modules found
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>