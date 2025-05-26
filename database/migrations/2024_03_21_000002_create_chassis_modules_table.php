<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chassis_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->integer('wheel_amount');
            $table->string('vehicle_type');
            $table->integer('width');
            $table->integer('height');
            $table->integer('length');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chassis_modules');
    }
}; 