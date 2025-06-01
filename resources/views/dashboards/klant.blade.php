<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Klant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">My Vehicle Timeslots</h3>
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
                                                
                                                @if($slot && $slot->vehicle->user_id === auth()->id())
                                                    <div class="bg-blue-100 p-2 rounded">
                                                        <p class="text-sm font-medium">Vehicle: {{ $slot->vehicle->name }}</p>
                                                        @if($slot->module_id)
                                                            <p class="text-sm">Module: {{ $slot->module->name }}</p>
                                                        @else
                                                            <p class="text-sm text-green-600">Final Assembly</p>
                                                        @endif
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">My Vehicles</h3>
                    <div class="space-y-4">
                        @forelse($vehicles as $vehicle)
                            <div class="border p-4 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <h4 class="font-medium text-lg">{{ $vehicle->name }}</h4>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($vehicle->status === 'in_production')
                                            bg-blue-100 text-blue-800
                                        @elseif($vehicle->status === 'to_be_delivered')
                                            bg-yellow-100 text-yellow-800
                                        @else
                                            bg-green-100 text-green-800
                                        @endif
                                    ">
                                        {{ str_replace('_', ' ', ucfirst($vehicle->status)) }}
                                    </span>
                                </div>
                            </div>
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