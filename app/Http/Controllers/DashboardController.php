<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Module;
use Illuminate\Http\Request;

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
        return view('dashboards.planner');
    }

    public function klant()
    {
        return view('dashboards.klant');
    }

    public function inkoper()
    {
        return view('dashboards.inkoper');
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
}