<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name', 300);
            $table->date('event_start_date');
            $table->date('event_end_date');
            $table->string('event_start_time', 50);
            $table->string('event_end_time', 50);
            $table->string('event_venue', 300);
            $table->string('event_body', 1000);
            $table->string('event_web_publish', 100);
            $table->string('event_status', 100);
            $table->foreignId('event_staff_id')->nullable()->constrained('staff')->cascadeOnDelete()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
