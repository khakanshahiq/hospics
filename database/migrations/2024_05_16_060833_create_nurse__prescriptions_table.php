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
        Schema::create('nurse__prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->nullable();
            $table->foreignId('nurse_id')->nullable();
            $table->string('medicine');
            $table->text('note')->nullable()->default('');
            $table->string('date');
            $table->string('morning');
            $table->string('afternoon');
            $table->string('evening');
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
        Schema::dropIfExists('nurse__prescriptions');
    }
};
