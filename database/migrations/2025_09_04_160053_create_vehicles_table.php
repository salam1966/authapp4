<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // Removed: $table->unsignedSmallInteger('sl')

            // Identification & general info
            $table->string('area', 100)->index();
            $table->string('registration_no', 50)->unique();
            $table->string('brand', 100)->index();
            $table->string('model', 100)->index();
            $table->unsignedSmallInteger('manufacture_year')->index();

            $table->enum('fuel_type', ['CNG', 'Octane', 'LPG', 'Hybrid'])->index();

            $table->string('location_pop', 120)->nullable();
            $table->string('purpose', 120)->nullable();

            $table->string('engine_no', 80)->nullable()->unique();
            $table->string('chassis_no', 80)->nullable()->unique();

            $table->unsignedInteger('mileage_from_purchase')->nullable();
            $table->date('inst_date')->nullable();
            $table->date('as_of_date')->nullable()->comment('Was "Today" in sheet');
            $table->unsignedSmallInteger('yis')->nullable();
            $table->decimal('unit_cost', 14, 2)->nullable();
            $table->unsignedSmallInteger('car_age_years')->nullable();

            $table->timestamps();

            $table->index(['brand', 'model']);
            $table->index(['area', 'fuel_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
