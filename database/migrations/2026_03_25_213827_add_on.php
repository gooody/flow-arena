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
        Schema::create('add_ons', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('status');
            $table->string('title');
            $table->string('alias')->unique();
            $table->text('description');
            $table->string('language', 10);
            $table->string('block_type', 20);
            $table->string('version', 11);
            $table->timestamps();
        });   

        Schema::create('user_group_add_ons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('add_on_id');
            $table->unsignedBigInteger('user_group_id');

            $table->unique(['add_on_id', 'user_group_id']);
            $table->foreign('user_group_id')
                ->references('id')
                ->on('user_groups')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreign('add_on_id')
                ->references('id')
                ->on('add_ons')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_group_add_ons');
        Schema::dropIfExists('add_ons');
    }
};
