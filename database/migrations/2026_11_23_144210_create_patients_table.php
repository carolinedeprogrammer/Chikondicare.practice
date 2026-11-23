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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
$table->string('patient_number')->unique();
$table->string('first_name');
$table->string('last_name');
$table->date('date_of_birth');
$table->string('gender');
$table->string('phone');
$table->string('email')->nullable();
$table->text('address')->nullable();
$table->string('next_of_kin_name');
$table->string('next_of_kin_relationship');
$table->string('next_of_kin_phone');
$table->unsignedBigInteger('primary_doctor_id')->nullable();
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
