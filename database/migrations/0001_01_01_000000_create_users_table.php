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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('dob'); // Date of Birth
            $table->string('email')->unique();
            $table->string('password');
            $table->string('contact_no');
            $table->string('address');
            $table->enum('gender', ['Male', 'Female']); // Gender
            $table->float('weight')->nullable(); // Weight in kg
            $table->string('blood_group');
            $table->integer('role')->nullable();
            $table->date('last_donation_date')->nullable();
            $table->string('reason')->nullable();
            $table->boolean('needs_regular')->default(false);
            $table->string('medical_report')->nullable();
            $table->integer('needs_frequency')->nullable();
            $table->integer('required_units')->nullable();
            $table->string('hospital')->nullable();
            $table->date('needed_date')->nullable();
            $table->enum('approval_status',['pending','approved','rejected'])->default('pending')->nullable();
            $table->enum('status', ['Pending','Donated','Received','Partial'])->default('Pending');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('profile_pic')->default('https://images.unsplash.com/photo-1502378735452-bc7d86632805?ixlib=rb-0.3.5&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&s=aa3a807e1bbdfd4364d1f449eaa96d82')->nullable();
            $table->timestamps();
            $table->rememberToken()->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
