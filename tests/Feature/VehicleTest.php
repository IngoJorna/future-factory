<?php

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Module;

test('can create a vehicle with required attributes', function () {
    
    $user = User::factory()->create();
    
    $chassisModule = Module::factory()->create(['type' => 'chassis']);
    $engineModule = Module::factory()->create(['type' => 'engine']);
    $wheelModule = Module::factory()->create(['type' => 'wheel']);
    $steeringModule = Module::factory()->create(['type' => 'steering']);
    $seatModule = Module::factory()->create(['type' => 'seat']);

    $vehicle = Vehicle::create([
        'name' => 'Test Vehicle',
        'user_id' => $user->id,
        'status' => 'pending',
        'vehicle_type' => 'car',
        'chassis_module_id' => $chassisModule->id,
        'engine_module_id' => $engineModule->id,
        'wheel_module_id' => $wheelModule->id,
        'steering_module_id' => $steeringModule->id,
        'seat_module_id' => $seatModule->id,
    ]);

    expect($vehicle)
        ->toBeInstanceOf(Vehicle::class)
        ->and($vehicle->name)->toBe('Test Vehicle')
        ->and($vehicle->user_id)->toBe($user->id)
        ->and($vehicle->status)->toBe('pending')
        ->and($vehicle->vehicle_type)->toBe('car')
        ->and($vehicle->chassis_module_id)->toBe($chassisModule->id)
        ->and($vehicle->engine_module_id)->toBe($engineModule->id)
        ->and($vehicle->wheel_module_id)->toBe($wheelModule->id)
        ->and($vehicle->steering_module_id)->toBe($steeringModule->id)
        ->and($vehicle->seat_module_id)->toBe($seatModule->id);
}); 