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