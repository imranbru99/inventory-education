<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0364_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->string('station_name');
            $table->string('skill_name');
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0364_crew');
    }
};
