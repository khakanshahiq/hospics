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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('public_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('disease');
            $table->string('phone_number');
            $table->string('date_of_birth');
            $table->string('age');
            $table->text('address');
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
        Schema::dropIfExists('patients');
    }
};
