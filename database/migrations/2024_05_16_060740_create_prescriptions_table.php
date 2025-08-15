<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->nullable();
            $table->foreignId('nurse_id')->nullable();
            $table->longText('patient_current_condition');
            $table->string('medicine');
            $table->string('dosage');
            $table->string('morning');
            $table->string('afternoon');
            $table->string('evening');
            $table->string('assign_date');
            $table->text('note')->nullable()->default('');
            $table->foreignId('addedBy')->nullable();
            $table->foreignId('updateBy')->nullable();
            $table->string('status')->nullable()->default('');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
