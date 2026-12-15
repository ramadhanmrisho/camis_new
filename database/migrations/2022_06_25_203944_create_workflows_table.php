<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workflows', function (Blueprint $table) {
            $table->id();
            $table->integer('appeal_application_id');
            $table->integer('sender_id');
            $table->integer('receiver_id');
            $table->integer('workflow_level_id');
            $table->text('minute');
            $table->date('deadline')->nullable();
            $table->enum('action',['create','view']);
            $table->enum('reply',['yes','no'])->default('no');
            $table->text('status');
            //$table->enum('category',['new','panel','recommendation','decision_letter','request_doc','submitted_doc_by_wcf']);
            $table->text('category');
            $table->foreign('appeal_application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('workflow_level_id')->references('id')->on('workflow_levels')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workflows');
    }
}
