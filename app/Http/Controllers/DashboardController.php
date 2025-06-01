<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Module;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Timeslot;
use App\Models\User;

class DashboardController extends Controller
{
    public function monteur()
    {
        $vehicles = Vehicle::all();
        return view('dashboards.monteur', compact('vehicles'));
    }

    public function showVehicle(Vehicle $vehicle)
    {
        $totalPrice = $vehicle->chassisModule->price +
                     $vehicle->engineModule->price +
                     $vehicle->wheelModule->price +
                     $vehicle->steeringModule->price +
                     $vehicle->seatModule->price;

        return view('dashboards.vehicle-details', compact('vehicle', 'totalPrice'));
    }

    public function planner(Request $request)
    {
        // Get the current week's dates
        $startOfWeek = Carbon::now()->startOfWeek();
        $dates = [];
        
        // Generate dates for the week (Monday to Friday)
        for ($i = 0; $i < 5; $i++) {
            $dates[] = $startOfWeek->copy()->addDays($i);
        }

        // Define time slots
        $timeSlots = [
            '09:00 - 11:00',
            '11:00 - 13:00',
            '13:00 - 15:00',
            '15:00 - 17:00'
        ];

        // Get existing timeslots for the week
        $existingTimeslots = Timeslot::whereBetween('date', [
            $startOfWeek->format('Y-m-d'),
            $startOfWeek->copy()->addDays(4)->format('Y-m-d')
        ])->get();

        // Get all vehicles
        $vehicles = Vehicle::all();
        
        // Get vehicles that have all their modules booked
        $vehiclesWithAllModulesBooked = $vehicles->filter(function($vehicle) use ($existingTimeslots) {
            $bookedModuleIds = $existingTimeslots->pluck('module_id')->filter()->unique();
            $vehicleModuleIds = [
                $vehicle->chassis_module_id,
                $vehicle->engine_module_id,
                $vehicle->wheel_module_id,
                $vehicle->steering_module_id,
                $vehicle->seat_module_id
            ];
            
            // Check if all vehicle's modules are booked
            return count(array_intersect($vehicleModuleIds, $bookedModuleIds->toArray())) === count($vehicleModuleIds);
        });

        // Get vehicles ready for final assembly (all modules booked but final assembly not done)
        $vehiclesReadyForAssembly = $vehiclesWithAllModulesBooked->filter(function($vehicle) use ($existingTimeslots) {
            // Get all module bookings for this vehicle
            $vehicleBookings = $existingTimeslots->where('vehicle_id', $vehicle->id)
                ->whereNotNull('module_id')
                ->sortBy('date')
                ->sortBy('starttime');

            // Get the last module booking
            $lastModuleBooking = $vehicleBookings->last();

            // Check if there's no final assembly booking
            $hasFinalAssembly = $existingTimeslots->where('vehicle_id', $vehicle->id)
                ->whereNull('module_id')
                ->first();

            // Vehicle is ready for assembly if it has all modules booked and no final assembly
            return $lastModuleBooking && !$hasFinalAssembly;
        });

        // Get available vehicles (those that don't have all modules booked)
        $availableVehicles = $vehicles->whereNotIn('id', $vehiclesWithAllModulesBooked->pluck('id'));

        // Get selected vehicle and its modules if any
        $selectedVehicle = null;
        $availableModules = collect();
        $selectedDate = null;
        $selectedTime = null;
        $isFinalAssembly = false;
        $lastModuleDateTime = null;

        if ($request->has('selected_vehicle_id') && $request->has('selected_date') && $request->has('selected_time')) {
            $selectedVehicle = Vehicle::find($request->selected_vehicle_id);
            $selectedDate = $request->selected_date;
            $selectedTime = $request->selected_time;
            
            if ($selectedVehicle) {
                // Check if this vehicle is ready for final assembly
                $isFinalAssembly = $vehiclesReadyForAssembly->contains('id', $selectedVehicle->id);

                if ($isFinalAssembly) {
                    // Get the last module booking datetime
                    $lastModuleBooking = $existingTimeslots->where('vehicle_id', $selectedVehicle->id)
                        ->whereNotNull('module_id')
                        ->sortBy('date')
                        ->sortBy('starttime')
                        ->last();

                    if ($lastModuleBooking) {
                        $lastModuleDateTime = Carbon::parse($lastModuleBooking->date->format('Y-m-d') . ' ' . $lastModuleBooking->starttime->format('H:i'));
                    }
                } else {
                    // Get booked module IDs for the week
                    $bookedModuleIds = $existingTimeslots->pluck('module_id')->filter()->unique();
                    
                    // Get all modules for this vehicle that aren't booked
                    $vehicleModuleIds = [
                        $selectedVehicle->chassis_module_id,
                        $selectedVehicle->engine_module_id,
                        $selectedVehicle->wheel_module_id,
                        $selectedVehicle->steering_module_id,
                        $selectedVehicle->seat_module_id
                    ];
                    
                    $availableModules = Module::whereIn('id', $vehicleModuleIds)
                        ->whereNotIn('id', $bookedModuleIds)
                        ->get();
                }
            }
        }

        return view('dashboards.planner', compact(
            'dates', 
            'timeSlots', 
            'existingTimeslots', 
            'availableVehicles', 
            'vehiclesReadyForAssembly',
            'availableModules',
            'selectedVehicle',
            'selectedDate',
            'selectedTime',
            'isFinalAssembly',
            'lastModuleDateTime'
        ));
    }

    public function klant()
    {
        // Get the current week's dates
        $startOfWeek = Carbon::now()->startOfWeek();
        $dates = [];
        
        // Generate dates for the week (Monday to Friday)
        for ($i = 0; $i < 5; $i++) {
            $dates[] = $startOfWeek->copy()->addDays($i);
        }

        // Define time slots
        $timeSlots = [
            '09:00 - 11:00',
            '11:00 - 13:00',
            '13:00 - 15:00',
            '15:00 - 17:00'
        ];

        // Get existing timeslots for the week
        $existingTimeslots = Timeslot::whereBetween('date', [
            $startOfWeek->format('Y-m-d'),
            $startOfWeek->copy()->addDays(4)->format('Y-m-d')
        ])->with(['vehicle', 'module'])->get();

        // Get customer's vehicles
        $vehicles = Vehicle::where('user_id', auth()->id())->get();

        return view('dashboards.klant', compact('dates', 'timeSlots', 'existingTimeslots', 'vehicles'));
    }

    public function inkoper()
    {
        $modules = Module::with(['chassisModule', 'engineModule', 'wheelModule', 'steeringModule', 'seatModule'])->get();
        return view('dashboards.inkoper', compact('modules'));
    }

    public function createVehicle(Request $request)
    {
        $selectedVehicleType = $request->get('vehicle_type');
        $modules = Module::when($selectedVehicleType, function($query) use ($selectedVehicleType) {
            return $query->where('vehicle_type', $selectedVehicleType);
        })->get()->groupBy('type');
        
        $customers = User::where('role', 'klant')->get();
        
        return view('dashboards.create-vehicle', compact('modules', 'selectedVehicleType', 'customers'));
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'vehicle_type' => 'required|string|in:step,fiets,scooter,personenauto,vrachtwagen,bus',
            'chassis_module_id' => 'required|exists:modules,id',
            'engine_module_id' => 'required|exists:modules,id',
            'wheel_module_id' => 'required|exists:modules,id',
            'steering_module_id' => 'required|exists:modules,id',
            'seat_module_id' => 'required|exists:modules,id',
        ]);

        $vehicle = Vehicle::create($validated);

        return redirect()->route('dashboard.monteur.vehicle', $vehicle)
            ->with('success', 'Vehicle created successfully!');
    }

    public function createModule(Request $request)
    {
        $selectedModuleType = $request->get('module_type');
        return view('dashboards.create-module', compact('selectedModuleType'));
    }

    public function storeModule(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'montage_time' => 'required|numeric|min:0',
            'module_type' => 'required|string|in:chassis,engine,wheel,steering,seat',
            'vehicle_type' => 'required|string|in:step,fiets,scooter,personenauto,vrachtwagen,bus',
        ]);

        // Create base module
        $module = Module::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'montage_time' => $validated['montage_time'],
            'type' => $validated['module_type'],
            'vehicle_type' => $validated['vehicle_type'],
        ]);

        // Create type-specific module
        switch ($validated['module_type']) {
            case 'chassis':
                $request->validate([
                    'wheel_amount' => 'required|integer|min:1',
                    'width' => 'required|numeric|min:0',
                    'height' => 'required|numeric|min:0',
                    'length' => 'required|numeric|min:0',
                ]);
                $module->chassisModule()->create([
                    'vehicle_type' => $validated['vehicle_type'],
                    'wheel_amount' => $request->wheel_amount,
                    'width' => $request->width,
                    'height' => $request->height,
                    'length' => $request->length,
                ]);
                break;

            case 'engine':
                $request->validate([
                    'engine_type' => 'required|string|in:electric,combustion,hybrid',
                    'power' => 'required|numeric|min:0',
                ]);
                $module->engineModule()->create([
                    'type' => $request->engine_type,
                    'power' => $request->power,
                ]);
                break;

            case 'wheel':
                $request->validate([
                    'wheel_type' => 'required|string|in:alloy,steel,carbon',
                    'diameter' => 'required|numeric|min:0',
                    'amount' => 'required|integer|min:1',
                ]);
                $module->wheelModule()->create([
                    'wheel_type' => $request->wheel_type,
                    'diameter' => $request->diameter,
                    'amount' => $request->amount,
                ]);
                break;

            case 'steering':
                $request->validate([
                    'shape' => 'required|string|in:round,sport,flat',
                    'special_modifications' => 'nullable|string|max:255',
                ]);
                $module->steeringModule()->create([
                    'shape' => $request->shape,
                    'special_modifications' => $request->special_modifications,
                ]);
                break;

            case 'seat':
                $request->validate([
                    'amount' => 'required|integer|min:1',
                    'material' => 'required|string|in:leather,fabric,synthetic',
                ]);
                $module->seatModule()->create([
                    'amount' => $request->amount,
                    'material' => $request->material,
                ]);
                break;
        }

        return redirect()->route('dashboard.inkoper')
            ->with('success', 'Module created successfully!');
    }

    public function editModule(Module $module)
    {
        return view('dashboards.edit-module', compact('module'));
    }

    public function updateModule(Request $request, Module $module)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'montage_time' => 'required|numeric|min:0',
            'vehicle_type' => 'required|string|in:step,fiets,scooter,personenauto,vrachtwagen,bus',
        ]);

        // Update base module
        $module->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'montage_time' => $validated['montage_time'],
            'vehicle_type' => $validated['vehicle_type'],
        ]);

        // Update type-specific module
        switch ($module->type) {
            case 'chassis':
                $request->validate([
                    'wheel_amount' => 'required|integer|min:1',
                    'width' => 'required|numeric|min:0',
                    'height' => 'required|numeric|min:0',
                    'length' => 'required|numeric|min:0',
                ]);
                $module->chassisModule->update([
                    'vehicle_type' => $validated['vehicle_type'],
                    'wheel_amount' => $request->wheel_amount,
                    'width' => $request->width,
                    'height' => $request->height,
                    'length' => $request->length,
                ]);
                break;

            case 'engine':
                $request->validate([
                    'engine_type' => 'required|string|in:electric,combustion,hybrid',
                    'power' => 'required|numeric|min:0',
                ]);
                $module->engineModule->update([
                    'type' => $request->engine_type,
                    'power' => $request->power,
                ]);
                break;

            case 'wheel':
                $request->validate([
                    'wheel_type' => 'required|string|in:alloy,steel,carbon',
                    'diameter' => 'required|numeric|min:0',
                    'amount' => 'required|integer|min:1',
                ]);
                $module->wheelModule->update([
                    'wheel_type' => $request->wheel_type,
                    'diameter' => $request->diameter,
                    'amount' => $request->amount,
                ]);
                break;

            case 'steering':
                $request->validate([
                    'shape' => 'required|string|in:round,sport,flat',
                    'special_modifications' => 'nullable|string|max:255',
                ]);
                $module->steeringModule->update([
                    'shape' => $request->shape,
                    'special_modifications' => $request->special_modifications,
                ]);
                break;

            case 'seat':
                $request->validate([
                    'amount' => 'required|integer|min:1',
                    'material' => 'required|string|in:leather,fabric,synthetic',
                ]);
                $module->seatModule->update([
                    'amount' => $request->amount,
                    'material' => $request->material,
                ]);
                break;
        }

        return redirect()->route('dashboard.inkoper')
            ->with('success', 'Module updated successfully!');
    }

    public function bookTimeslot(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'starttime' => 'required|date_format:H:i',
            'endtime' => 'required|date_format:H:i',
            'vehicle_id' => 'required|exists:vehicles,id',
            'module_id' => 'nullable|exists:modules,id'
        ]);

        // Check if timeslot is already booked
        $existingTimeslot = Timeslot::where('date', $validated['date'])
            ->where('starttime', $validated['starttime'])
            ->first();

        if ($existingTimeslot) {
            return back()->with('error', 'This timeslot is already booked.');
        }

        // If booking a module (not final assembly)
        if ($validated['module_id']) {
            // Check if module is already booked
            $existingModuleBooking = Timeslot::where('module_id', $validated['module_id'])
                ->where('date', $validated['date'])
                ->where('starttime', $validated['starttime'])
                ->first();

            if ($existingModuleBooking) {
                return back()->with('error', 'This module is already booked for this timeslot.');
            }
        } else {
            // For final assembly, check if all modules are booked
            $vehicle = Vehicle::find($validated['vehicle_id']);
            $vehicleModuleIds = [
                $vehicle->chassis_module_id,
                $vehicle->engine_module_id,
                $vehicle->wheel_module_id,
                $vehicle->steering_module_id,
                $vehicle->seat_module_id
            ];

            $bookedModules = Timeslot::whereIn('module_id', $vehicleModuleIds)
                ->where('vehicle_id', $validated['vehicle_id'])
                ->get();

            if (count($bookedModules) < count($vehicleModuleIds)) {
                return back()->with('error', 'All modules must be booked before final assembly.');
            }

            // Get the last module booking datetime
            $lastModuleBooking = $bookedModules->sortBy('date')->sortBy('starttime')->last();
            $lastModuleDateTime = Carbon::parse($lastModuleBooking->date->format('Y-m-d') . ' ' . $lastModuleBooking->starttime->format('H:i'));
            $assemblyDateTime = Carbon::parse($validated['date'] . ' ' . $validated['starttime']);

            // Check if assembly is being booked before the last module
            if ($assemblyDateTime->lt($lastModuleDateTime)) {
                return back()->with('error', 'Final assembly must be booked after the last module installation.');
            }

            // Check if final assembly is already booked
            $existingAssembly = Timeslot::where('vehicle_id', $validated['vehicle_id'])
                ->whereNull('module_id')
                ->first();

            if ($existingAssembly) {
                return back()->with('error', 'Final assembly is already booked for this vehicle.');
            }
        }

        // Create new timeslot
        Timeslot::create($validated);

        return back();
    }
}