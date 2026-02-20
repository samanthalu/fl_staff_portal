<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_files', function (Blueprint $table) {
            $table->bigInteger('sf_id');
            $table->string('sf_type', '300');
            $table->string('sf_filename', '300');
            $table->string('sf_path', '500');
            $table->string('sf_format', '30');
            $table->string('sf_filesize', '300');
            $table->foreignId('sf_staff_id')->nullable()->constrained('staff')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_files');
    }
};
