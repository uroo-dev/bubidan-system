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
        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->string('employee_number', 50)->nullable()->unique();
            $table->string('full_name');
            $table->string('professional_title', 100)->nullable();
            $table->string('profession', 50)->index();
            $table->string('license_number', 100)->nullable();
            $table->date('license_expiry_date')->nullable();
            $table->text('address')->nullable();
            $table->string('employment_status', 30)->default('active')->index();
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');
    }
};
