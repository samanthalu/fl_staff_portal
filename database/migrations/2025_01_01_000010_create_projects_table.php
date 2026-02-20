<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('proj_serial', '30');
            $table->string('proj_name', '300');
            $table->string('proj_type', '100');
            $table->string('proj_thematic', '300');
            $table->string('proj_overview', '1300');
            $table->text('proj_description');
            $table->text('proj_csr_services');
            $table->string('proj_value_mwk')->nullable();
            $table->string('proj_value_usd')->nullable();
            $table->string('proj_country', '50');
            $table->string('proj_location', '400');
            $table->string('proj_funder', '500');
            $table->string('proj_contact_person', '500');
            $table->string('proj_partners', '500')->nullable();
            $table->string('proj_pi', '300');
            $table->string('proj_team', '500')->nullable();
            $table->date('proj_start_date');
            $table->date('proj_end_date');
            $table->integer('proj_duration');
            $table->string('proj_duration_measure', '50');
            $table->string('proj_status', '30');
            $table->bigInteger('proj_staff_creator');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
