<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pf_proj_id')->nullable()->constrained('projects')->cascadeOnUpdate()->nullOnDelete();
            $table->string('pf_filename', '500');
            $table->string('pf_path', '300');
            $table->string('pf_filetype', '300');
            $table->integer('pf_filesize');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_files');
    }
};
