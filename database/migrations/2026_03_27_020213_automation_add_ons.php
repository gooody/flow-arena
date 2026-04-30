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
        Schema::create('automation_add_ons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('automation_id');
            $table->unsignedBigInteger('add_on_id');
            $table->string('alias');
            $table->integer('x');
            $table->integer('y');

            $table->foreign('automation_id')
                ->references('id')
                ->on('automations')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('add_on_id')
                ->references('id')
                ->on('add_ons')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });   


        Schema::table('automations', function (Blueprint $table) {
            $table->unsignedBigInteger('initial_automation_add_on_id')->nullable()->before('id');;
            
            $table->foreign('initial_automation_add_on_id', 'initial_automation_add_on')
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
        Schema::dropIfExists('automation_add_ons');
    }
};
