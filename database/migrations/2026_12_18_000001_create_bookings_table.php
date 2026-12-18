<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('client_name');
            $table->string('client_email')->nullable();
            $table->string('client_phone', 20);
            $table->string('event_type');
            $table->string('package_name');
            $table->date('event_date')->index();
            $table->string('location_type')->default('Ranchi');
            $table->string('location');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending')->index();
            $table->text('admin_remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}
