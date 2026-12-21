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
        Schema::create('anc_examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->decimal('lila_cm', 4, 1)->nullable();
            $table->decimal('fundal_height', 4, 1)->nullable();
            $table->integer('fetal_heart_rate')->nullable();
            $table->string('presentation')->nullable();
            $table->decimal('hb', 4, 1)->nullable();
            $table->string('urine_protein')->nullable();
            $table->string('hiv_result')->nullable();
            $table->string('syphilis_result')->nullable();
            $table->string('hbsag_result')->nullable();
            $table->integer('iron_tablets')->nullable();
            $table->string('td_dose')->nullable();
            $table->text('assessment')->nullable();
            $table->text('plan')->nullable();
            $table->json('risk_flags')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anc_examinations');
    }
};
