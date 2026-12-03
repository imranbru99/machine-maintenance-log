<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0156_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->string('shift_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->string('phone_no');
            $table->boolean('active_crew')->default(false);
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0156_crew');
    }
};
