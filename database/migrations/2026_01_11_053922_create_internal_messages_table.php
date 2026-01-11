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
        Schema::create('internal_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('sender_id')->nullable()->references('id')->on('users');
            $table->foreignUuid('recipient_id')->nullable()->references('id')->on('users');

            $table->string('subject');
            $table->text('content');
            $table->string('status')->default('unread');

            $table->foreignUuid('parent_message_id')->nullable()
                ->references('id')->on('internal_messages');

            $table->boolean('is_edited')->default(false);
            $table->timestampTz('edited_at')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestampTz('deleted_at')->nullable();
            $table->json('deleted_for')->default(json_encode([]));
            $table->foreignUuid('task_id')->nullable()->constrained('tasks')->nullOnDelete();

            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_messages');
    }
};
