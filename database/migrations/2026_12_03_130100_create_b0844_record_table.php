<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0844_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->dateTime('booked_for')->nullable();
            $table->unsignedInteger('qty_done')->default(0);
            $table->dateTime('window_start')->nullable();
            $table->text('condition_note')->nullable();
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0844_record');
    }
};
