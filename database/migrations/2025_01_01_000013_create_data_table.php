<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('data_user_id');
            $table->string('data_filename', 300);
            $table->string('data_filetype', 300);
            $table->string('data_filesize', 300);
            $table->string('data_path', 300);
            $table->string('data_project', 300)->nullable();
            $table->foreignId('data_project_id')->nullable()->constrained('projects')->cascadeOnUpdate()->nullOnDelete();
            $table->string('data_description', 500)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
