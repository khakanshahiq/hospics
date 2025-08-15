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
        Schema::table('users', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('profile_pic_url')->nullable();
            $table->string('profile_pic_public_id')->nullable();
            $table->string('last_name')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();
            $table->string('specialist')->nullable();
            $table->json('education_documents')->nullable();
            $table->json('identity_cardIds')->nullable();
            $table->foreignId('addedBy')->nullable();
            $table->foreignId('updateBy')->nullable();
            $table->string('status')->nullable()->default('');
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            
            $table->dropColumn('title');
            $table->dropColumn('profile_pic_url');
            $table->dropColumn('profile_pic_public_id');
            $table->dropColumn('last_name');
            $table->dropColumn('date_of_birth');
            $table->dropColumn('phone_number');
            $table->dropColumn('address');
            $table->dropColumn('specialist');
            $table->dropColumn('education_documents');
            $table->dropColumn('identity_cardIds');
            $table->dropColumn('addedBy')->nullable();
            $table->dropColumn('updateBy')->nullable();
            $table->dropColumn('status')->nullable()->default('');

        });
    }
};
