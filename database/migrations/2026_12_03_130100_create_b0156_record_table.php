<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0156_record', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code');
            $table->string('fault_title');
            $table->date('reported_on')->nullable();
            $table->string('batch_code');
            $table->boolean('released')->default(false);
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0156_record');
    }
};
