<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wake_alarms', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('time_hm');
            $table->string('days');
            $table->boolean('armed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wake_alarms');
    }
};
