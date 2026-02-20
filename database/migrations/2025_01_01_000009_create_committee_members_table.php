<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mem_com_id')->nullable()->constrained('committees')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->cascadeOnUpdate()->nullOnDelete();
            $table->string('mem_position', 300);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_members');
    }
};
