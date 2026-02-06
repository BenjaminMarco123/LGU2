<?php
// database/migrations/xxxx_create_documents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_filename');
            $table->string('file_path');
            $table->string('file_type');
            $table->integer('file_size');
            $table->enum('type', ['Ordinance', 'Resolution', 'Report', 'Minutes', 'Other'])->default('Report');
            $table->string('committee')->nullable();
            $table->date('meeting_date')->nullable();
            $table->enum('status', ['uploaded', 'processing', 'completed', 'failed'])->default('uploaded');
            
            // AI Analysis fields
            $table->text('summary')->nullable();
            $table->json('key_points')->nullable();
            $table->json('recommendations')->nullable();
            $table->json('topics')->nullable();
            $table->string('ai_detected_type')->nullable();
            $table->integer('confidence')->nullable();
            $table->text('raw_ai_response')->nullable();
            $table->text('error_message')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
            $table->index('type');
            $table->index('committee');
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};