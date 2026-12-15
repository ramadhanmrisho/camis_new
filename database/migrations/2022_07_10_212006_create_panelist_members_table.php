<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePanelistMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('panelist_members', function (Blueprint $table) {
            $table->id();
            $table->integer('appeal_application_id');
            $table->integer('created_by');
            $table->text('full_name');
            $table->text('designation');
            $table->text('institution');
            $table->text('status');
            $table->foreign('appeal_application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('panelist_members');
    }
}
