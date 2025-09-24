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
        Schema::create('lunar_missions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('launch_date');
            $table->date('landing_date')->nullable();
            $table->string('command_module')->nullable();
            $table->string('lunar_module')->nullable();
            $table->string('launch_site_name');
            $table->decimal('launch_site_latitude', 10, 7);
            $table->decimal('launch_site_longitude', 10, 7);
            $table->string('landing_site_name')->nullable();
            $table->decimal('landing_site_latitude', 10, 7)->nullable();
            $table->decimal('landing_site_longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lunar_missions');
    }
};
