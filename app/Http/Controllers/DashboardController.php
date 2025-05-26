<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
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
}