<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppealImplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appeal_implications', function (Blueprint $table) {
            $table->id();
            $table->integer('appeal_application_id');
            $table->integer('created_by');
            $table->integer('subject_matter_id');
            $table->text('subject_matter_value');
            $table->text('implication')->nullable();
            $table->text('status');
            $table->foreign('appeal_application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('subject_matter_id')->references('id')->on('subject_matters')->onDelete('cascade');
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
        Schema::dropIfExists('appeal_implications');
    }
}
