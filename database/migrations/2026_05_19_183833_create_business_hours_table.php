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
        Schema::create('business_hours', function (Blueprint $table) {         
        $table->id();
        /*
        monday, tuesday, etc
        */
        $table->string('day')->unique();
        /*
        salon open or closed
        */
        $table->boolean('is_open')
              ->default(true);
        /*
        opening hours
        */
        $table->time('open_time')
              ->nullable();

        $table->time('close_time')
              ->nullable();

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_hours');
    }
};
