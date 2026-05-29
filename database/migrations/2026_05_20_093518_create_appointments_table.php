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
        Schema::create('appointments', function (Blueprint $table) {

            $table->id();

            /*
            Customer Info
            */

            $table->string('customer_name');

            $table->string('phone_number');

            /*
            Staff Relation
            */

            $table->foreignId('staff_id')
                ->constrained('staffs')
                ->onDelete('cascade');

            /*
            Appointment Date & Time
            */

            $table->date('appointment_date');

            $table->string('appointment_time');

            /*
            Notes
            */

            $table->text('notes')
                ->nullable();

            /*
            Booking Status
            */

            $table->enum('status', [
                'pending',
                'confirmed',
                'completed',
                'cancelled'
            ])->default('confirmed');

            $table->timestamps();
        });

        /*
        Pivot table for services
        */

        Schema::create('appointment_service', function (Blueprint $table) {

            $table->id();

            $table->foreignId('appointment_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('service_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('appointment_service');

        Schema::dropIfExists('appointments');
    }
};