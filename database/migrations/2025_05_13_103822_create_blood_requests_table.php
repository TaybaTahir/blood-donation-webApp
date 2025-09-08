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
            $table->foreignId('recipient_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('blood_group');
            $table->dateTime('needed_by');
            $table->string('urgency');
            $table->string('contact_no');
            $table->text('reason');
            $table->integer('required_units');
            $table->string('location');
            $table->text('hospital');
            $table->boolean('confirmation')->default(false);
            $table->enum('status', ['pending', 'partial', 'donated','closed','cancelled'])->default('pending');
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('cancel_reason')->nullable()->constrained('users')->onDelete('cascade');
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
