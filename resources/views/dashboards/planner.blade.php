<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Planner Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 border-b text-left">Date</th>
                                    @foreach($timeSlots as $timeSlot)
                                        <th class="px-4 py-3 border-b text-center">
                                            {{ $timeSlot }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dates as $date)
                                    <tr>
                                        <td class="px-4 py-3 border-b font-semibold align-top">
                                            {{ $date->format('D d/m') }}
                                        </td>
                                        @foreach($timeSlots as $timeSlot)
                                            <td class="px-4 py-3 border-b min-w-[200px]">
                                                @php
                                                    $slot = $existingTimeslots->first(function($timeslot) use ($date, $timeSlot) {
                                                        return $timeslot->date->format('Y-m-d') === $date->format('Y-m-d') &&
                                                               $timeslot->starttime->format('H:i') === substr($timeSlot, 0, 5);
                                                    });
                                                @endphp
                                                
                                                @if($slot)
                                                    <div class="bg-blue-100 p-3 rounded h-full">
                                                        @if($slot->vehicle_id)
                                                            <p class="text-sm font-medium">Vehicle: {{ $slot->vehicle->name ?? 'N/A' }}</p>
                                                        @endif
                                                        @if($slot->module_id)
                                                            <p class="text-sm font-medium">Module: {{ $slot->module->name ?? 'N/A' }}</p>
                                                        @else
                                                            <p class="text-sm font-medium text-green-600">Final Assembly</p>
                                                        @endif
                                                    </div>
                                                @else
                                                    @if(!$selectedVehicle || ($selectedDate !== $date->format('Y-m-d') || $selectedTime !== substr($timeSlot, 0, 5)))
                                                        <form action="{{ route('dashboard.planner') }}" method="GET" class="h-full">
                                                            <input type="hidden" name="selected_date" value="{{ $date->format('Y-m-d') }}">
                                                            <input type="hidden" name="selected_time" value="{{ substr($timeSlot, 0, 5) }}">
                                                            <div class="space-y-2">
                                                                <select name="selected_vehicle_id" onchange="this.form.submit()" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                                                    <option value="">Select Vehicle</option>
                                                                    @foreach($availableVehicles as $vehicle)
                                                                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                                                                    @endforeach
                                                                    @foreach($vehiclesReadyForAssembly as $vehicle)
                                                                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }} (Ready for Assembly)</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('dashboard.planner.book-timeslot') }}" method="POST" class="h-full">
                                                            @csrf
                                                            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                                                            <input type="hidden" name="starttime" value="{{ substr($timeSlot, 0, 5) }}">
                                                            <input type="hidden" name="endtime" value="{{ substr($timeSlot, 8, 5) }}">
                                                            <input type="hidden" name="vehicle_id" value="{{ $selectedVehicle->id }}">
                                                            
                                                            <div class="space-y-2">
                                                                <div class="text-sm font-medium text-gray-700">
                                                                    Selected: {{ $selectedVehicle->name }}
                                                                </div>
                                                                
                                                                @if($isFinalAssembly)
                                                                    @php
                                                                        $currentDateTime = Carbon\Carbon::parse($selectedDate . ' ' . $selectedTime);
                                                                        $canBookAssembly = !$lastModuleDateTime || $currentDateTime->gt($lastModuleDateTime);
                                                                    @endphp
                                                                    @if($canBookAssembly)
                                                                        <input type="hidden" name="module_id" value="">
                                                                        <div class="text-sm font-medium text-green-600">
                                                                            Final Assembly
                                                                        </div>
                                                                        <div class="flex space-x-2">
                                                                            <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                                Book
                                                                            </button>
                                                                            <a href="{{ route('dashboard.planner') }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-center">
                                                                                Cancel
                                                                            </a>
                                                                        </div>
                                                                    @else
                                                                        <div class="text-sm font-medium text-red-600">
                                                                            Final assembly can only be booked after {{ $lastModuleDateTime->format('D d/m H:i') }}
                                                                        </div>
                                                                        <a href="{{ route('dashboard.planner') }}" class="block w-full bg-gray-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-center mt-2">
                                                                            Cancel
                                                                        </a>
                                                                    @endif
                                                                @else
                                                                    <select name="module_id" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                                                        <option value="">Select Module</option>
                                                                        @foreach($availableModules as $module)
                                                                            <option value="{{ $module->id }}">{{ $module->name }} ({{ $module->type }})</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <div class="flex space-x-2">
                                                                        <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                            Book
                                                                        </button>
                                                                        <a href="{{ route('dashboard.planner') }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-center">
                                                                            Cancel
                                                                        </a>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </form>
                                                    @endif
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>