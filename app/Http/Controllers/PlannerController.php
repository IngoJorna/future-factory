<?php

namespace App\Http\Controllers;

use App\Models\Timeslot;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlannerController extends Controller
{
    public function index()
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

        return view('planner.index', compact('dates', 'timeSlots', 'existingTimeslots'));
    }
} 