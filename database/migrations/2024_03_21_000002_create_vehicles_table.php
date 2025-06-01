<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('status')->default('in_production');
            $table->foreignId('chassis_module_id')->constrained('modules');
            $table->foreignId('engine_module_id')->constrained('modules');
            $table->foreignId('wheel_module_id')->constrained('modules');
            $table->foreignId('steering_module_id')->constrained('modules');
            $table->foreignId('seat_module_id')->constrained('modules');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
}; 