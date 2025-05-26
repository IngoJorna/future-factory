<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('steering_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->string('special_modifications')->nullable();
            $table->string('shape');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('steering_modules');
    }
}; 