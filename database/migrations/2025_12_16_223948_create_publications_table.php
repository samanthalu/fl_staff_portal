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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('journal');
            $table->string('volume');
            $table->string('issue');
            $table->integer('year');
            $table->string('doi');
            $table->string('url');
            $table->text('abstract')->nullable();
            $table->string('keywords', 1000);
            $table->string('type')->nullable();
            $table->string('publisher')->nullable();
            $table->string('pages');
            $table->string('isbn')->nullable();
            $table->string('issn')->nullable();
            $table->string('series')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
