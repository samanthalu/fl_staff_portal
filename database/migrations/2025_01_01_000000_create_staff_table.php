<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('staff_title', '50');
            $table->string('staff_first_name', '100');
            $table->string('staff_initials', '10')->nullable();
            $table->string('staff_last_name', '100');
            $table->string('staff_position', '200');
            $table->string('staff_emp_id', '10')->nullable();
            $table->string('staff_rank')->nullable();
            $table->string('staff_status', '50')->nullable();
            $table->string('staff_phone', '20');
            $table->string('staff_email', '100');
            $table->string('staff_photo', '300')->nullable();
            $table->string('staff_cv', '300')->nullable();
            $table->string('staff_has_attachments', '10')->nullable();
            $table->string('staff_qualifications', '500');
            $table->string('staff_reg_complete')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
