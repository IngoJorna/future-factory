<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function monteur()
    {
        return view('dashboards.monteur');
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