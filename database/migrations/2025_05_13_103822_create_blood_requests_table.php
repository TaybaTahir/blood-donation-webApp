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
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('recipient_id')->nullable()->change();
            $table->foreignId('recipient_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('blood_group');
            $table->dateTime('needed_by');
            $table->string('urgency');
            $table->string('contact_no');
            $table->text('reason');
            $table->string('location')->nullable();
            $table->boolean('confirmation')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
