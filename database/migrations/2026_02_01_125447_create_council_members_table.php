<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('council_members', function (Blueprint $table) {
            $table->id();
            $table->string('district'); // District I, II, etc.
            $table->string('name');
            $table->string('position'); // Councilor, Chairman, etc.
            $table->string('primary_committee');
            $table->json('additional_committees')->nullable();
            $table->json('educational_attainment')->nullable();
            $table->text('professional_background')->nullable();
            $table->string('member_id')->unique(); // QC23-D1-001
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('office_address')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('leadership_position')->nullable(); // President Pro-Tempore, etc.
            $table->date('term_start');
            $table->date('term_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0); // For sorting
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['district', 'is_active']);
            $table->index('member_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('council_members');
    }
};