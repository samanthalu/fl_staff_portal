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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_title', 300);
            $table->string('proposal_type', 100);
            $table->string('proposal_description', 500)->nullable();
            $table->string('proposal_keywords', 1000)->nullable();
            $table->string('proposal_summary', 1000)->nullable();
            $table->string('proposal_path', 1000)->nullable();
            $table->string('proposal_filename', 300)->nullable();
            $table->string('proposal_format', 50)->nullable();
            $table->string('proposal_filesize', 100)->nullable();
            $table->enum('proposal_status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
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
        Schema::dropIfExists('proposals');
    }
};
