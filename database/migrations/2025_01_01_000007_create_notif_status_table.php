<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notif_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ns_staff_id')->nullable()->constrained('staff')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('ns_notif_id')->nullable()->constrained('notifs')->cascadeOnUpdate()->nullOnDelete();
            $table->string('ns_staff_read', 500)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notif_status');
    }
};
