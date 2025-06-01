<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Module;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Timeslot;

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

    public function planner()
    {
        // Get the current week's dates
        $startOfWeek = Carbon::now()->startOfWeek();
        $dates = [];
        
        // Generate dates for the week
        for ($i = 0; $i < 7; $i++) {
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
            $startOfWeek->copy()->addDays(6)->format('Y-m-d')
        ])->get();

        return view('dashboards.planner', compact('dates', 'timeSlots', 'existingTimeslots'));
    }

    public function klant()
    {
        return view('dashboards.klant');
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
        
        return view('dashboards.create-vehicle', compact('modules', 'selectedVehicleType'));
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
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
}