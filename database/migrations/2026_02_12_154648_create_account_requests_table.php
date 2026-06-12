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
        Schema::create('account_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();

            $table->enum('target_role', ['admin', 'pimpinan']);

            $table->enum('action', ['create', 'update', 'delete']);

            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->json('data')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_requests');
    }
};
