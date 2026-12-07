<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->nullable()->unique()->constrained('appointments')->nullOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cashier_id')->constrained('users');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('payment_method', ['cash', 'card', 'transfer'])->default('cash');
            $table->enum('status', ['paid', 'voided'])->default('paid');
            $table->text('notes')->nullable();
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->index(['paid_at', 'status']);
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained('specialties');
            $table->foreignId('therapist_id')->constrained('users'); // Consultora que atendió
            $table->string('service_name'); // Snapshot del nombre
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2); // Snapshot del precio
            $table->decimal('line_total', 10, 2);
            $table->enum('commission_type', ['percent', 'fixed'])->default('percent');
            $table->decimal('commission_rate', 10, 2)->default(0); // % o monto fijo aplicado
            $table->decimal('commission_amount', 10, 2)->default(0); // Comisión calculada en $
            $table->timestamps();

            $table->index(['therapist_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};