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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruiter_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('company_name');
            $table->string('location');
            $table->enum('type', ['full-time', 'part-time', 'contract', 'remote'])->default('full-time');
            $table->string('salary_min')->nullable();
            $table->string('salary_max')->nullable();
            $table->longText('description');
            $table->text('responsibilities')->nullable();
            $table->enum('status', ['active', 'closed', 'draft'])->default('active');
            $table->integer('applicants_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
