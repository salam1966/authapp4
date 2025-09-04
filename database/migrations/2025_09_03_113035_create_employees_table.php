<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('eid')->unique();   // safer headroom
            $table->string('name');

            $table->string('email')->nullable()->unique();
            $table->string('mobile')->nullable()->unique();

            $table->foreignId('department_id')
                  ->constrained()        // departments(id)
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();  // change to ->nullOnDelete() + nullable() if desired

            $table->foreignId('designation_id')
                  ->constrained()
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('location_id')
                  ->constrained()
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();

            $table->index(['department_id', 'designation_id', 'location_id'], 'emp_lookup_idx');
            // optional:
            // $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
