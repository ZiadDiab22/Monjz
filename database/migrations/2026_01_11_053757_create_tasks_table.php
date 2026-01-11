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
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');
            $table->unsignedTinyInteger('priority')->default(1);

            $table->foreignUuid('assigned_to')->nullable()->references('id')->on('users');
            $table->foreignUuid('assigned_by')->nullable()->references('id')->on('users');
            $table->foreignUuid('department_id')->nullable()->nullOnDelete();

            $table->timestamp('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->foreignUuid('team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->boolean('is_urgent')->default(false);
            $table->integer('rating')->nullable()->check('rating >= 1 AND rating <= 5');
            $table->text('rating_comment')->nullable();
            $table->timestampTz('rated_at')->nullable();
            $table->foreignUuid('rated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('closed_at')->nullable();
            $table->foreignUuid('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
