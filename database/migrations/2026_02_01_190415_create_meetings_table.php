<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('time');
            $table->enum('location_type', ['onsite', 'online']);
            $table->string('location_details')->nullable();
            $table->string('status')->default('scheduled');
            $table->json('committees')->nullable();
            $table->json('invited_members')->nullable();
            $table->json('confirmed_members')->nullable();
            $table->text('agenda')->nullable();
            $table->text('minutes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('meetings');
    }
};