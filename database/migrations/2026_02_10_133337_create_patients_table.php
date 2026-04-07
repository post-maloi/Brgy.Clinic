<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('patients', function (Blueprint $table) {
        // Set your custom ID as the Primary Key
        $table->string('patient_id')->primary(); 
        
        $table->string('first_name');
        $table->string('middle_name')->nullable();
        $table->string('last_name');
        $table->date('birthday');
        $table->string('gender');
        $table->string('service');
        $table->text('address');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};