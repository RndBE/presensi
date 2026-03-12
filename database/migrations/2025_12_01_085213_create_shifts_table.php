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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->time('schedule_in');
            $table->time('schedule_out');
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->string('color', 20)->nullable(); // e.g. #FFAA00
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->boolean('enable_validation')->default(false);
            $table->integer('min_clock_in')->nullable();   // minutes before schedule_in
            $table->integer('max_clock_out')->nullable();  // minutes after schedule_out

            $table->boolean('enable_grace')->default(false);
            $table->integer('grace_in')->nullable();   // minutes early allowed
            $table->integer('grace_out')->nullable();  // minutes late allowed

            $table->boolean('enable_ot')->default(false);
            $table->integer('ot_before')->nullable();  // overtime before schedule
            $table->integer('ot_after')->nullable();   // overtime after schedule

            $table->foreignId('location_setting_id')
                ->nullable()
                ->constrained('location_settings')
                ->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
