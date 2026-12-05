<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day'); // 0 = Lunes ... 6 = Domingo
            $table->boolean('active')->default(false);

            $table->time('morning_start')->default('09:00:00');
            $table->time('morning_end')->default('13:00:00');
            $table->time('afternoon_start')->default('15:00:00');
            $table->time('afternoon_end')->default('19:00:00');

            $table->timestamps();
            $table->unique(['user_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};