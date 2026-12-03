<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0364_record', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->string('bin_code');
            $table->unsignedInteger('reorder_at')->default(0);
            $table->date('expiry_on')->nullable();
            $table->string('reference_code');
            $table->string('location_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0364_record');
    }
};
