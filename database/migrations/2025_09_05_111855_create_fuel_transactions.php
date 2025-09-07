<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fuel_transactions', function (Blueprint $t) {
            $t->id();

            // Core
            $t->date('tx_date');
            $t->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreignId('initiator_id')->constrained('employees')->cascadeOnUpdate()->restrictOnDelete();

            // Fuel & reading
            $t->enum('fuel_type', ['CNG','Octane','LPG','Hybrid']);
            $t->unsignedInteger('odometer');

            // Quantity & money
            $t->decimal('litres', 8, 3);
            $t->decimal('rate_per_litre', 8, 2);
            $t->decimal('amount', 10, 2);

            // Payment method & evidence
            $t->enum('payment_method', ['bkash','cash','gss_slip','card'])->index();
            $t->string('payment_ref', 120)->nullable();        // bKash trx ID or slip no.
            $t->string('payer_phone', 20)->nullable();         // if captured on row
            $t->string('attachment_path', 255)->nullable();    // receipt/slip image path

            // Workflow
            $t->enum('status', [
                'draft','submitted','approved_supervisor','approved_director','rejected','paid'
            ])->default('draft')->index();

            // Submission
            $t->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('submitted_at')->nullable();

            // Supervisor approval
            $t->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('supervisor_at')->nullable();

            // Director approval
            $t->foreignId('director_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('director_at')->nullable();

            // Accounts (payment)
            $t->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('paid_at')->nullable();
            $t->string('payment_note', 255)->nullable(); // any accounts remark

            $t->text('reject_reason')->nullable();

            $t->timestamps();

            // Reporting indexes
            $t->index(['vehicle_id', 'tx_date'], 'fuel_tx_vehicle_date_idx');
            $t->index(['initiator_id', 'tx_date'], 'fuel_tx_initiator_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_transactions');
    }
};
