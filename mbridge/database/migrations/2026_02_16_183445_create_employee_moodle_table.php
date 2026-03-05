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
        Schema::create('employee_moodle', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username')->unique();
            $table->string('emp_number')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('init_password');
            $table->string('personal_email');
            $table->string('corporate_email')->nullable();
            $table->string('city')->nullable();
            $table->string('timezone')->nullable();
            $table->string('emp_position')->nullable();
            $table->enum('sex', ['male', 'female']);
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('fullname');
            $table->string('worklocation')->nullable();
            $table->boolean('emp_active_status')->default(1);
            $table->string('emp_status')->nullable();
            $table->string('area_outlet')->nullable();
            $table->string('regional_manager_name')->nullable();
            $table->string('moodle_student_id')->nullable();
            $table->timestamp('last_moodle_sync')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_moodle');
    }
};
