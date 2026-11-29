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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lab_id')->constrained('labs')->restrictOnDelete();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->text('purpose');
            $table->unsignedInteger('participants');
            $table->string('status', 20)->default('menunggu')->index();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['lab_id', 'booking_date', 'status'], 'bookings_lab_date_status_index');
            $table->index(['user_id', 'status'], 'bookings_user_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
