<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('specialties', function (Blueprint $table) {
            if (!Schema::hasColumn('specialties', 'is_combo')) {
                $table->boolean('is_combo')->default(false)->after('description');
            }
            if (!Schema::hasColumn('specialties', 'duration_minutes')) {
                $table->unsignedInteger('duration_minutes')->default(60)->after('is_combo');
            }
            if (!Schema::hasColumn('specialties', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->after('duration_minutes');
            }
            if (!Schema::hasColumn('specialties', 'cabin_type')) {
                $table->string('cabin_type', 60)->nullable()->after('price');
            }
        });

        if (!Schema::hasTable('specialty_combo_items')) {
            Schema::create('specialty_combo_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('combo_specialty_id');
                $table->unsignedBigInteger('service_specialty_id');
                $table->timestamps();

                $table->unique(['combo_specialty_id', 'service_specialty_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specialty_combo_items');

        Schema::table('specialties', function (Blueprint $table) {
            $columns = array_filter(
                ['is_combo', 'duration_minutes', 'price', 'cabin_type'],
                fn ($col) => Schema::hasColumn('specialties', $col)
            );

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};