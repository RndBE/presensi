<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePresensi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->date('tanggal');

            $table->time('clock_in')->nullable();
            $table->decimal('latitude_in', 12, 6)->nullable();
            $table->decimal('longitude_in', 12, 6)->nullable();
            $table->text('catatan_in')->nullable();
            $table->string('alamat_in')->nullable();
            $table->string('photo_in')->nullable();

            $table->time('clock_out')->nullable();
            $table->decimal('latitude_out', 12, 6)->nullable();
            $table->decimal('longitude_out', 12, 6)->nullable();
            $table->text('catatan_out')->nullable();
            $table->string('alamat_out')->nullable();
            $table->string('photo_out')->nullable();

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
        Schema::dropIfExists('table_presensi');
    }
}
