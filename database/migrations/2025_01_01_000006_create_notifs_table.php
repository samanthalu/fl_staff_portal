<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notif_staff_id')->nullable()->constrained('staff')->cascadeOnUpdate()->nullOnDelete();
            $table->string('notif_body', '500');
            $table->dateTime('notif_date_created');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifs');
    }
};
