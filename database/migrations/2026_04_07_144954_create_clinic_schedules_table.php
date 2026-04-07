<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('clinic_schedules', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // e.g., "Public Holiday", "Dr. Cruz Out", "Staff Meeting"
        $table->enum('type', ['Holiday', 'Doctor_Absent', 'Clinic_Event', 'Special_Service']);
        $table->date('start_date');
        $table->date('end_date')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_schedules');
    }
};
