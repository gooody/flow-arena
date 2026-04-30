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
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status');
            $table->string('automation_title');
            $table->unsignedBigInteger('automation_id');         // there is no foreign, this is important for looning
            $table->unsignedBigInteger('automation_add_on_id')->nullable();   // there is no foreign, this is important for looning
            $table->text('message');
            $table->json('data')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
