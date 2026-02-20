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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->string('report_title', 300);
            $table->string('report_type', 100);
            $table->string('report_path', 300);
            $table->string('report_filename', 100);
            $table->string('report_format', 50);
            $table->string('report_filesize', 100);
            $table->string('report_description', 500)->nullable();
            $table->string('report_keywords', 1000)->nullable();
            $table->string('report_summary', 1000)->nullable();
            $table->enum('report_status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
