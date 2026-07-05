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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->foreignId('requestor_id')->nullable()->constrained('users');
            $table->string('requestor_name')->nullable();
            $table->string('walk_in_name')->nullable();
            $table->foreignId('department_id')->constrained('departments');
            $table->foreignId('request_type_id')->constrained('request_types');
            $table->text('description');
            $table->enum('urgency', ['low', 'medium', 'high', 'urgent'])->default('low');
            $table->enum('status', [
                'pending',
                'in_process',
                'completed',
                'cancelled',
                'escalated'
            ])->default('pending');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('daily_queue_number');
            $table->date('queue_date');
            $table->date('requested_date');
            $table->time('requested_time');
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('estimated_completion')->nullable();  
            $table->dateTime('completed_at')->nullable();
            $table->boolean('is_carried_over')->default(false);
            $table->date('carried_over_date')->nullable();
            $table->text('remarks')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->boolean('is_manual')->default(false);
            $table->unsignedBigInteger('manual_noted_by')->nullable();
            $table->foreign('manual_noted_by')->references('id')->on('users')->onDelete('set null');
            $table->text('internal_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
