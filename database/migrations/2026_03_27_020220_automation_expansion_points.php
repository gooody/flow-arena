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
        Schema::create('automation_expansion_points', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('automation_id');
            $table->unsignedBigInteger('from_automation_add_on_id')->nullable();
            $table->unsignedBigInteger('to_automation_add_on_id')->nullable();
            $table->integer('x');
            $table->integer('y');
            $table->string('key', 60)->nullable();
            $table->string('label')->default('');

            $table->unique(['automation_id','key','from_automation_add_on_id'], 'key_ids_unique');

            $table->foreign('automation_id')
                ->references('id')
                ->on('automations')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('from_automation_add_on_id', 'automation_from')
                ->references('id')
                ->on('automation_add_ons')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('to_automation_add_on_id', 'automation_to')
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
        Schema::dropIfExists('automation_expansion_points');
    }
};
