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
        Schema::create('t_lesson', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained('m_course')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->string('video_path')->nullable();
            $table->string('video_original_name')->nullable();
            $table->enum('video_status', ['uploading', 'ready', 'failed'])->default('uploading');
            $table->string('video_error')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->foreignUuid('created_by')->nullable()->constrained('d_user')->nullOnDelete();
            $table->foreignUuid('updated_by')->nullable()->constrained('d_user')->nullOnDelete();
            $table->foreignUuid('deleted_by')->nullable()->constrained('d_user')->nullOnDelete();

            $table->index(['course_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_lesson');
    }
};
