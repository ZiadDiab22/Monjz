<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('(UUID())'));;

            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('contract_type');
            $table->string('status');

            $table->date('start_date');
            $table->date('end_date');

            $table->decimal('base_salary', 12, 2);
            $table->string('currency')->default('SAR');
            $table->text('terms')->nullable();

            $table->foreignUuid('created_by')->nullable()->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
