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
        Schema::create('automation_add_on_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('automation_id');
            $table->unsignedBigInteger('automation_add_on_id');
            $table->string('option', 60);
            $table->string('value');
            $table->unique(['option', 'automation_id', 'automation_add_on_id'], 'automation_add_on_options_unique');

            $table->foreign('automation_id')
                ->references('id')
                ->on('automations')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('automation_add_on_id')
                ->references('id')
                ->on('automation_add_ons')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automation_add_on_options');
    }
};
