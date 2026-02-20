<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_whereabouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sw_staff_id')->nullable()->constrained('staff')->cascadeOnUpdate()->nullOnDelete();
            $table->string('sw_whereto', '300');
            $table->string('sw_duration', '300')->nullable();
            $table->date('sw_date_from');
            $table->date('sw_date_to');
            $table->string('sw_purpose', '500');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_whereabouts');
    }
};
