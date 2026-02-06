<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meeting_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained()->onDelete('cascade');
            $table->foreignId('council_member_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['invited', 'confirmed', 'declined', 'tentative'])->default('invited');
            $table->boolean('attended')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['meeting_id', 'council_member_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('meeting_attendees');
    }
};