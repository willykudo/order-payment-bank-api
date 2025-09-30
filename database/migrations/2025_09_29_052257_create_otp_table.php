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
        Schema::create('otp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('otp_purpose_id')->references('id')->on('otp_purpose');
            $table->string('address');
            $table->string('type');
            $table->string('code');
            $table->timestamp('used_at')->nullable();
            $table->datetime('expired_at');
            $table->integer('attemps_count')->default(0);
            $table->integer('max_attemps')->default(5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp');
    }
};
