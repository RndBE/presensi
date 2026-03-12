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
        Schema::create('tax_infos', function (Blueprint $table) {
            $table->id();
            $table->string('npwp_old')->nullable();
            $table->string('npwp_new')->nullable();
            $table->string('taxable_date')->nullable();
            $table->string('tax_person_name')->nullable();
            $table->string('tax_person_npwp_old')->nullable();
            $table->string('tax_person_npwp_new')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_infos');
    }
};
