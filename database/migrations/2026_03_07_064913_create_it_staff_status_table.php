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
        Schema::create('it_staff_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->enum('status', [
                'available',
                'on_job',
                'in_meeting',
                'under_time',
                'on_special_request',
                'under_maintenance',
                'day_off',
                'on_leave',
                'done_for_day'
            ])->default('available');
            $table->foreignId('current_task_id')->nullable()->constrained('requests')->nullOnDelete();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('it_staff_status');
    }
};
