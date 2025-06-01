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
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 border-b">Time</th>
                                    @foreach($dates as $date)
                                        <th class="px-4 py-2 border-b">
                                            {{ $date->format('D d/m') }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($timeSlots as $timeSlot)
                                    <tr>
                                        <td class="px-4 py-2 border-b font-semibold">
                                            {{ $timeSlot }}
                                        </td>
                                        @foreach($dates as $date)
                                            <td class="px-4 py-2 border-b">
                                                @php
                                                    $slot = $existingTimeslots->first(function($timeslot) use ($date, $timeSlot) {
                                                        return $timeslot->date->format('Y-m-d') === $date->format('Y-m-d') &&
                                                               $timeslot->starttime->format('H:i') === substr($timeSlot, 0, 5);
                                                    });
                                                @endphp
                                                
                                                @if($slot)
                                                    <div class="bg-blue-100 p-2 rounded">
                                                        @if($slot->vehicle_id)
                                                            <p class="text-sm">Vehicle: {{ $slot->vehicle->name ?? 'N/A' }}</p>
                                                        @endif
                                                        @if($slot->module_id)
                                                            <p class="text-sm">Module: {{ $slot->module->name ?? 'N/A' }}</p>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="h-16 border border-dashed border-gray-300 rounded hover:bg-gray-50 cursor-pointer">
                                                        <span class="text-gray-400 text-sm">Available</span>
                                                    </div>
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